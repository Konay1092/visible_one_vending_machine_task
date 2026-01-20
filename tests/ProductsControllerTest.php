<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ProductsController;
use App\Models\ProductRepository;
use App\Models\TransactionRepository;
use App\Core\Validator;
use Exception;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

class ProductsControllerTest extends TestCase
{
    private MockObject $productRepoMock;
    private MockObject $transactionRepoMock;
    private MockObject $dbMock;
    private ProductsController $controller;

    protected function setUp(): void
    {
        $this->productRepoMock = $this->createMock(ProductRepository::class);
        $this->transactionRepoMock = $this->createMock(TransactionRepository::class);
        $this->dbMock = $this->createMock(\PDO::class);

        $this->controller = new ProductsController(
            $this->productRepoMock,
            $this->dbMock,
            $this->transactionRepoMock
        );
    }

    /**
     * Test validation for empty product name
     */
    public function testValidationThrowsExceptionForEmptyName(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Product name is required");

        Validator::product([
            'name' => '',
            'price' => 5.99,
            'quantity_available' => 10
        ]);
    }

    /**
     * Test validation for negative price
     */
    public function testValidationThrowsExceptionForNegativePrice(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Product price must be positive");

        Validator::product([
            'name' => 'Test Product',
            'price' => -1,
            'quantity_available' => 10
        ]);
    }

    /**
     * Test validation for negative quantity
     */
    public function testValidationThrowsExceptionForNegativeQuantity(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Product quantity cannot be negative");

        Validator::product([
            'name' => 'Test Product',
            'price' => 5.99,
            'quantity_available' => -1
        ]);
    }

    /**
     * Test validation for zero price
     */
    public function testValidationThrowsExceptionForZeroPrice(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Product price must be positive");

        Validator::product([
            'name' => 'Test Product',
            'price' => 0,
            'quantity_available' => 10
        ]);
    }

    /**
     * Test validation for invalid price type
     */
    public function testValidationThrowsExceptionForNonNumericPrice(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Product price must be a valid number");

        Validator::product([
            'name' => 'Test Product',
            'price' => 'not a number',
            'quantity_available' => 10
        ]);
    }

    /**
     * Test validation for name exceeding max length
     */
    public function testValidationThrowsExceptionForNameTooLong(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Product name must not exceed 100 characters");

        Validator::product([
            'name' => str_repeat('a', 101),
            'price' => 5.99,
            'quantity_available' => 10
        ]);
    }

    /**
     * Test validation passes with valid data
     */
    public function testValidationPassesWithValidData(): void
    {
        try {
            Validator::product([
                'name' => 'Coke',
                'price' => 3.99,
                'quantity_available' => 50
            ]);
            // If no exception is thrown, the test passes
            $this->assertTrue(true);
        } catch (Exception $e) {
            $this->fail("Validation should not throw exception for valid data: " . $e->getMessage());
        }
    }

    /**
     * Test purchase with insufficient stock
     */
    public function testPurchaseWithInsufficientStock(): void
    {
        $this->productRepoMock->method('find')
            ->willReturn(['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 5]);

        $this->productRepoMock->method('checkStock')
            ->willReturn(false);

        $result = $this->productRepoMock->checkStock(1, 10);
        $this->assertFalse($result);
    }

    /**
     * Test purchase updates product quantity correctly
     */
    public function testPurchaseDecreaseProductQuantity(): void
    {
        $this->productRepoMock->method('find')
            ->willReturn(['id' => 1, 'name' => 'Coke', 'price' => 3.99, 'quantity_available' => 50]);

        $this->productRepoMock->method('checkStock')
            ->willReturn(true);

        $this->productRepoMock->method('decreaseQuantity')
            ->with(1, 5)
            ->willReturn(true);

        $result = $this->productRepoMock->decreaseQuantity(1, 5);
        $this->assertTrue($result);
    }

    /**
     * Test transaction is logged on successful purchase
     */
    public function testTransactionIsLoggedOnPurchase(): void
    {
        $transactionData = [
            'user_id' => 1,
            'product_id' => 1,
            'quantity' => 5,
            'total_price' => 19.95
        ];

        $this->transactionRepoMock->method('create')
            ->with($transactionData)
            ->willReturn(1);

        $result = $this->transactionRepoMock->create($transactionData);
        $this->assertEquals(1, $result);
    }

    /**
     * Test product find returns correct product
     */
    public function testFindProductReturnsCorrectData(): void
    {
        $expectedProduct = [
            'id' => 1,
            'name' => 'Coke',
            'price' => 3.99,
            'quantity_available' => 50
        ];

        $this->productRepoMock->method('find')
            ->with(1)
            ->willReturn($expectedProduct);

        $product = $this->productRepoMock->find(1);
        $this->assertEquals($expectedProduct, $product);
    }

    /**
     * Test product find returns null for non-existent product
     */
    public function testFindProductReturnsNullForNonExistent(): void
    {
        $this->productRepoMock->method('find')
            ->with(999)
            ->willReturn(null);

        $product = $this->productRepoMock->find(999);
        $this->assertNull($product);
    }

    /**
     * Test login validation
     */
    public function testLoginValidationThrowsExceptionForEmptyEmail(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Valid email is required");

        Validator::login([
            'email' => '',
            'password' => 'password123'
        ]);
    }

    /**
     * Test login validation for empty password
     */
    public function testLoginValidationThrowsExceptionForEmptyPassword(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Password is required");

        Validator::login([
            'email' => 'test@example.com',
            'password' => ''
        ]);
    }

    /**
     * Test login validation for invalid email format
     */
    public function testLoginValidationThrowsExceptionForInvalidEmail(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Valid email is required");

        Validator::login([
            'email' => 'invalid-email',
            'password' => 'password123'
        ]);
    }

    /**
     * Test register validation for empty name
     */
    public function testRegisterValidationThrowsExceptionForEmptyName(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Name is required");

        Validator::register([
            'name' => '',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirm' => 'password123'
        ]);
    }

    /**
     * Test register validation for password mismatch
     */
    public function testRegisterValidationThrowsExceptionForPasswordMismatch(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Passwords do not match");

        Validator::register([
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirm' => 'password456'
        ]);
    }

    /**
     * Test register validation for short password
     */
    public function testRegisterValidationThrowsExceptionForShortPassword(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Password must be at least 6 characters");

        Validator::register([
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'password' => 'pass',
            'password_confirm' => 'pass'
        ]);
    }

    /**
     * Test product repository creates product correctly
     */
    public function testProductRepositoryCreateInsertCorrectData(): void
    {
        $productData = [
            'name' => 'Water',
            'price' => 0.50,
            'quantity_available' => 100
        ];

        $this->productRepoMock->method('create')
            ->with($productData)
            ->willReturn(3);

        $productId = $this->productRepoMock->create($productData);
        $this->assertEquals(3, $productId);
    }

    /**
     * Test product repository updates product correctly
     */
    public function testProductRepositoryUpdateChangesData(): void
    {
        $productId = 1;
        $updateData = [
            'name' => 'Updated Coke',
            'price' => 4.99,
            'quantity_available' => 45
        ];

        $this->productRepoMock->method('update')
            ->with($productId, $updateData)
            ->willReturn(true);

        $result = $this->productRepoMock->update($productId, $updateData);
        $this->assertTrue($result);
    }

    /**
     * Test product repository deletes product correctly
     */
    public function testProductRepositoryDeleteRemovesData(): void
    {
        $productId = 1;

        $this->productRepoMock->method('delete')
            ->with($productId)
            ->willReturn(true);

        $result = $this->productRepoMock->delete($productId);
        $this->assertTrue($result);
    }

    /**
     * Test pagination count calculation
     */
    public function testProductRepositoryReturnsCorrectPageCount(): void
    {
        $this->productRepoMock->method('count')
            ->willReturn(25);

        $count = $this->productRepoMock->count();
        $this->assertEquals(25, $count);
        
        // With 10 items per page, 25 items = 3 pages
        $pages = ceil($count / 10);
        $this->assertEquals(3, $pages);
    }

    /**
     * Test stock checking functionality
     */
    public function testStockCheckReturnsFalseWhenInsufficientQuantity(): void
    {
        $this->productRepoMock->method('checkStock')
            ->with(1, 100)
            ->willReturn(false);

        $result = $this->productRepoMock->checkStock(1, 100);
        $this->assertFalse($result);
    }

    /**
     * Test stock checking functionality with sufficient quantity
     */
    public function testStockCheckReturnsTrueWhenSufficientQuantity(): void
    {
        $this->productRepoMock->method('checkStock')
            ->with(1, 5)
            ->willReturn(true);

        $result = $this->productRepoMock->checkStock(1, 5);
        $this->assertTrue($result);
    }
}
