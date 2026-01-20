<?php

/**
 * Swagger Configuration for Vending Machine API
 * 
 * @OA\Info(
 *     title="Vending Machine API",
 *     description="PHP Vending Machine System with JWT Authentication",
 *     version="1.0.0",
 *     @OA\Contact(
 *         name="Support",
 *         email="support@vendingmachine.com"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost",
 *     description="Development Server"
 * )
 * 
 * @OA\Components(
 *     @OA\SecurityScheme(
 *         type="http",
 *         description="Login with email and password to get JWT token",
 *         name="Authorization",
 *         in="header",
 *         scheme="bearer",
 *         bearerFormat="JWT",
 *         securityScheme="bearerAuth"
 *     ),
 *     @OA\Schema(
 *         schema="Product",
 *         @OA\Property(property="id", type="integer", example=1),
 *         @OA\Property(property="name", type="string", example="Soda Can"),
 *         @OA\Property(property="price", type="number", format="float", example=1.50),
 *         @OA\Property(property="quantity_available", type="integer", example=100)
 *     ),
 *     @OA\Schema(
 *         schema="User",
 *         @OA\Property(property="id", type="integer", example=1),
 *         @OA\Property(property="name", type="string", example="John Doe"),
 *         @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *         @OA\Property(property="role", type="string", enum={"ADMIN","USER"}, example="USER")
 *     ),
 *     @OA\Schema(
 *         schema="Transaction",
 *         @OA\Property(property="id", type="integer", example=1),
 *         @OA\Property(property="user_id", type="integer", example=1),
 *         @OA\Property(property="product_id", type="integer", example=1),
 *         @OA\Property(property="quantity", type="integer", example=2),
 *         @OA\Property(property="total_price", type="number", format="float", example=3.00),
 *         @OA\Property(property="created_at", type="string", format="date-time")
 *     ),
 *     @OA\Schema(
 *         schema="Error",
 *         @OA\Property(property="error", type="string", example="Error message")
 *     )
 * )
 * 
 * @OA\Tag(
 *     name="Authentication",
 *     description="User authentication endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Products",
 *     description="Product management endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Transactions",
 *     description="Transaction history endpoints"
 * )
 */
class OpenAPI
{
}
