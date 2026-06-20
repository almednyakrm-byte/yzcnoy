<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

class TestComments extends TestCase
{
    private $comments;

    protected function setUp(): void
    {
        $this->comments = new Comments();
    }

    public function testGetAllComments()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);

        // Act
        $result = $this->comments->get_all_comments($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }

    public function testAddComment()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['post_id' => 1, 'content' => 'test']);

        // Act
        $result = $this->comments->add_comment($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(201, $result['status']);
    }

    public function testUpdateComment()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['id' => 1, 'post_id' => 1, 'content' => 'test']);

        // Act
        $result = $this->comments->update_comment($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }

    public function testDeleteComment()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['id' => 1]);

        // Act
        $result = $this->comments->delete_comment($mockRequest, $mockResponse);

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals(200, $result['status']);
    }
}
