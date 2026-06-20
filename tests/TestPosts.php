<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

class TestPosts extends TestCase
{
    private $posts;

    protected function setUp(): void
    {
        $this->posts = new Posts();
    }

    public function testGetAllPosts()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->posts->get_all_posts($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }

    public function testAddPost()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['title' => 'test', 'content' => 'test']);

        // Act
        $result = $this->posts->add_post($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(201, $result['status']);
    }

    public function testUpdatePost()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['id' => 1, 'title' => 'test', 'content' => 'test']);

        // Act
        $result = $this->posts->update_post($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }

    public function testDeletePost()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['id' => 1]);

        // Act
        $result = $this->posts->delete_post($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }
}
