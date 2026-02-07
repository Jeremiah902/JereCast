<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use App\Models\Like;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_like_a_video()
    {
        // Create a user and video
        $user = User::factory()->create();
        $video = Video::factory()->create(['status' => 'approved']);

        // Act as the user and make a POST request to like the video
        $response = $this->actingAs($user)
            ->postJson("/video/{$video->id}/like/toggle");

        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'liked' => true,
                'message' => 'Video liked'
            ]);

        // Assert the like was created in the database
        $this->assertDatabaseHas('likes', [
            'user_id' => $user->id,
            'video_id' => $video->id
        ]);

        // Assert the video's like count was incremented
        $video->refresh();
        $this->assertEquals(1, $video->likes_count);
    }

    /** @test */
    public function user_can_unlike_a_video()
    {
        // Create a user and video
        $user = User::factory()->create();
        $video = Video::factory()->create(['status' => 'approved']);

        // First, like the video
        $this->actingAs($user)->postJson("/video/{$video->id}/like/toggle");

        // Then unlike it
        $response = $this->actingAs($user)
            ->postJson("/video/{$video->id}/like/toggle");

        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'liked' => false,
                'message' => 'Video unliked'
            ]);

        // Assert the like was removed from the database
        $this->assertDatabaseMissing('likes', [
            'user_id' => $user->id,
            'video_id' => $video->id
        ]);

        // Assert the video's like count was decremented
        $video->refresh();
        $this->assertEquals(0, $video->likes_count);
    }

    /** @test */
    public function unauthenticated_user_cannot_like_video()
    {
        $video = Video::factory()->create(['status' => 'approved']);

        $response = $this->postJson("/video/{$video->id}/like/toggle");

        $response->assertStatus(401); // Unauthorized
    }

    /** @test */
    public function cannot_like_nonexistent_video()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson("/video/999999/like/toggle");

        $response->assertStatus(404); // Not Found
    }

    /** @test */
    public function cannot_like_unapproved_video()
    {
        $user = User::factory()->create();
        $video = Video::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($user)
            ->postJson("/video/{$video->id}/like/toggle");

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Video is not available'
            ]);
    }
}
