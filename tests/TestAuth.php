<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

class TestAuth extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    public function testLogin()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['username' => 'test', 'password' => 'test']);

        // Act
        $result = $this->auth->login($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }

    public function testRegister()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['username' => 'test', 'password' => 'test', 'email' => 'test@example.com']);

        // Act
        $result = $this->auth->register($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(201, $result['status']);
    }

    public function testGetSession()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->auth->get_session($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }

    public function testDeleteSession()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->auth->delete_session($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }
}
