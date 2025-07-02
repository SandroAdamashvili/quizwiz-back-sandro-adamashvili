<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Level;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_quizzes_by_partial_title()
    {
        $matchingQuiz = Quiz::factory()->create(['title' => 'Geography']);
        $nonMatchingQuiz = Quiz::factory()->create(['title' => 'History']);

        $response = $this->getJson('/api/quizzes?filter[title]=grap');

        $response->assertOk();
        $response->assertJsonFragment(['title' => $matchingQuiz->title]);
        $response->assertJsonMissing(['title' => $nonMatchingQuiz->title]);
    }

    public function test_filter_quizzes_by_category_id()
    {
        $category = Category::factory()->create();
        $thisCategoryQuiz = Quiz::factory()->hasAttached($category)->create();
        $otherCategoryQuiz = Quiz::factory()->create();

        $response = $this->getJson("/api/quizzes?filter[category_id]={$category->id}");

        $response->assertOk()
            ->assertJsonFragment(['title' => $thisCategoryQuiz->title])
            ->assertJsonMissing(['title' => $otherCategoryQuiz->title]);
    }

    public function test_filter_quizzes_by_level_id()
    {
        $level = Level::factory()->create();
        $thisLevelQuiz = Quiz::factory()->for($level)->create();
        $otherLevelQuiz = Quiz::factory()->create();

        $response = $this->getJson("/api/quizzes?filter[level_id]={$level->id}");

        $response->assertOk()
            ->assertJsonFragment(['title' => $thisLevelQuiz->title])
            ->assertJsonMissing(['title' => $otherLevelQuiz->title]);
    }

    public function test_filter_quizzes_by_completed_quizzes()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $quizCompleted = Quiz::factory()->create();
        $quizNotCompleted = Quiz::factory()->create();

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompleted->id,
        ]);

        $response = $this->getJson('/api/quizzes?filter[myQuizzes]=1');

        $response->assertOk()
            ->assertJsonFragment(['title' => $quizCompleted->title])
            ->assertJsonMissing(['title' => $quizNotCompleted->title]);
    }

    public function test_filter_quizzes_by_not_completed()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $quizCompleted = Quiz::factory()->create();
        $quizNotCompleted = Quiz::factory()->create();

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompleted->id,
        ]);

        $response = $this->getJson('/api/quizzes?filter[notCompleted]=1');

        $response->assertOk()
            ->assertJsonFragment(['title' => $quizNotCompleted->title])
            ->assertJsonMissing(['title' => $quizCompleted->title]);
    }

    public function test_sorting_by_title_ascending()
    {
        $quiz1 = Quiz::factory()->create(['title' => 'quiz 1']);
        $quiz2 = Quiz::factory()->create(['title' => 'quiz 2']);

        $response = $this->getJson('/api/quizzes?sort=title');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz1->title, $quiz2->title], $titles);
    }

    public function test_sorting_by_popularity_descending()
    {
        $quiz1 = Quiz::factory()->create(['total_attempts' => 10]);
        $quiz2 = Quiz::factory()->create(['total_attempts' => 50]);

        $response = $this->getJson('/api/quizzes?sort=-total_attempts');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz2->title, $quiz1->title], $titles);
    }

    public function test_sorting_by_created_at_descending()
    {
        $quiz1 = Quiz::factory()->create(['created_at' => now()]);
        $quiz2 = Quiz::factory()->create(['created_at' => now()->subDay()]);

        $response = $this->getJson('/api/quizzes?sort=-created_at');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz1->title, $quiz2->title], $titles);
    }

    public function test_filter_quizzes_by_category_and_partial_title_search()
    {
        $category = Category::factory()->create();
        $matchingQuizWithCategory = Quiz::factory()->hasAttached($category)->create(['title' => 'Geography with category']);
        $matchingQuizWithoutCategory = Quiz::factory()->create(['title' => 'Geography without category']);
        $nonMatchingQuizWithCategory = Quiz::factory()->hasAttached($category)->create(['title' => 'History']);

        $response = $this->getJson("/api/quizzes?filter[title]=grap&filter[category_id]={$category->id}");

        $response->assertOk();
        $response->assertJsonFragment(['title' => $matchingQuizWithCategory->title]);
        $response->assertJsonMissing(['title' => $matchingQuizWithoutCategory->title]);
        $response->assertJsonMissing(['title' => $nonMatchingQuizWithCategory->title]);
    }

    public function test_filter_quizzes_by_level_and_partial_title_search()
    {
        $level = Level::factory()->create();
        $matchingQuizWithLevel = Quiz::factory()->for($level)->create(['title' => 'Geography with category']);
        $matchingQuizWithoutLevel = Quiz::factory()->create(['title' => 'Geography without category']);
        $nonMatchingQuizWithLevel = Quiz::factory()->for($level)->create(['title' => 'History']);

        $response = $this->getJson("/api/quizzes?filter[title]=grap&filter[level_id]={$level->id}");

        $response->assertOk();
        $response->assertJsonFragment(['title' => $matchingQuizWithLevel->title]);
        $response->assertJsonMissing(['title' => $matchingQuizWithoutLevel->title]);
        $response->assertJsonMissing(['title' => $nonMatchingQuizWithLevel->title]);
    }

    public function test_filter_quizzes_by_level_and_by_category()
    {
        $level = Level::factory()->create();
        $category = Category::factory()->create();

        $quizWithLevelWithCategory = Quiz::factory()->for($level)->hasAttached($category)->create();
        $quizWithLevelWithoutCategory = Quiz::factory()->for($level)->create();
        $quizWithoutLevelWithCategory = Quiz::factory()->hasAttached($category)->create();

        $response = $this->getJson("/api/quizzes?filter[level_id]={$level->id}&filter[category_id]={$category->id}");

        $response->assertOk();
        $response->assertJsonFragment(['title' => $quizWithLevelWithCategory->title]);
        $response->assertJsonMissing(['title' => $quizWithLevelWithoutCategory->title]);
        $response->assertJsonMissing(['title' => $quizWithoutLevelWithCategory->title]);
    }

    public function test_filter_quizzes_by_completed_quizzes_and_partial_title_search()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $matchingQuizCompleted = Quiz::factory()->create(['title' => 'Geography completed']);
        $nonMatchingQuizCompleted = Quiz::factory()->create(['title' => 'History']);
        $matchingQuizNotCompleted = Quiz::factory()->create(['title' => 'Geography not completed']);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $matchingQuizCompleted->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $nonMatchingQuizCompleted->id,
        ]);

        $response = $this->getJson('/api/quizzes?filter[title]=grap&filter[myQuizzes]=1');

        $response->assertOk();
        $response->assertJsonFragment(['title' => $matchingQuizCompleted->title]);
        $response->assertJsonMissing(['title' => $matchingQuizNotCompleted->title]);
        $response->assertJsonMissing(['title' => $nonMatchingQuizCompleted->title]);
    }

    public function test_filter_quizzes_by_not_completed_quizzes_and_partial_title_search()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $matchingQuizCompleted = Quiz::factory()->create(['title' => 'Geography completed']);
        $nonMatchingQuizCompleted = Quiz::factory()->create(['title' => 'History']);
        $matchingQuizNotCompleted = Quiz::factory()->create(['title' => 'Geography not completed']);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $matchingQuizCompleted->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $nonMatchingQuizCompleted->id,
        ]);

        $response = $this->getJson('/api/quizzes?filter[title]=grap&filter[notCompleted]=1');

        $response->assertOk();
        $response->assertJsonMissing(['title' => $matchingQuizCompleted->title]);
        $response->assertJsonFragment(['title' => $matchingQuizNotCompleted->title]);
        $response->assertJsonMissing(['title' => $nonMatchingQuizCompleted->title]);
    }

    public function test_filter_quizzes_by_completed_quizzes_and_category()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $category = Category::factory()->create();

        $quizCompletedWithCategory = Quiz::factory()->hasAttached($category)->create();
        $quizNotCompletedWithCategory = Quiz::factory()->hasAttached($category)->create();
        $quizCompletedWithoutCategory = Quiz::factory()->create();

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithCategory->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithoutCategory->id,
        ]);

        $response = $this->getJson("/api/quizzes?filter[category_id]={$category->id}&filter[myQuizzes]=1");

        $response->assertOk();
        $response->assertJsonFragment(['title' => $quizCompletedWithCategory->title]);
        $response->assertJsonMissing(['title' => $quizCompletedWithoutCategory->title]);
        $response->assertJsonMissing(['title' => $quizNotCompletedWithCategory->title]);
    }

    public function test_filter_quizzes_by_not_completed_quizzes_and_category()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $category = Category::factory()->create();

        $quizCompletedWithCategory = Quiz::factory()->hasAttached($category)->create();
        $quizNotCompletedWithCategory = Quiz::factory()->hasAttached($category)->create();
        $quizCompletedWithoutCategory = Quiz::factory()->create();

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithCategory->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithoutCategory->id,
        ]);

        $response = $this->getJson("/api/quizzes?filter[category_id]={$category->id}&filter[notCompleted]=1");

        $response->assertOk();
        $response->assertJsonMissing(['title' => $quizCompletedWithCategory->title]);
        $response->assertJsonMissing(['title' => $quizCompletedWithoutCategory->title]);
        $response->assertJsonFragment(['title' => $quizNotCompletedWithCategory->title]);
    }

    public function test_filter_quizzes_by_completed_quizzes_and_level()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $level = Level::factory()->create();

        $quizCompletedWithLevel = Quiz::factory()->for($level)->create();
        $quizNotCompletedWithLevel = Quiz::factory()->for($level)->create();
        $quizCompletedWithoutLevel = Quiz::factory()->create();

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithLevel->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithoutLevel->id,
        ]);

        $response = $this->getJson("/api/quizzes?filter[level_id]={$level->id}&filter[myQuizzes]=1");

        $response->assertOk();
        $response->assertJsonFragment(['title' => $quizCompletedWithLevel->title]);
        $response->assertJsonMissing(['title' => $quizCompletedWithoutLevel->title]);
        $response->assertJsonMissing(['title' => $quizNotCompletedWithLevel->title]);
    }

    public function test_filter_quizzes_by_not_completed_quizzes_and_level()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $level = Level::factory()->create();

        $quizCompletedWithLevel = Quiz::factory()->for($level)->create();
        $quizNotCompletedWithLevel = Quiz::factory()->for($level)->create();
        $quizCompletedWithoutLevel = Quiz::factory()->create();

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithLevel->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizCompletedWithoutLevel->id,
        ]);

        $response = $this->getJson("/api/quizzes?filter[level_id]={$level->id}&filter[notCompleted]=1");

        $response->assertOk();
        $response->assertJsonMissing(['title' => $quizCompletedWithLevel->title]);
        $response->assertJsonMissing(['title' => $quizCompletedWithoutLevel->title]);
        $response->assertJsonFragment(['title' => $quizNotCompletedWithLevel->title]);
    }

    public function test_sorting_by_title_ascending_and_filter_by_partial_title()
    {
        $quiz1 = Quiz::factory()->create(['title' => 'Quiz A']);
        $quiz2 = Quiz::factory()->create(['title' => 'Quiz B']);

        $response = $this->getJson('/api/quizzes?sort=title&filter[title]=Quiz');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz1->title, $quiz2->title], $titles);
    }

    public function test_sorting_by_title_descending_and_filter_by_completed_quizzes()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $quiz1 = Quiz::factory()->create(['title' => 'Quiz A']);
        $quiz2 = Quiz::factory()->create(['title' => 'Quiz B']);
        $quiz3 = Quiz::factory()->create(['title' => 'Quiz C']);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quiz1->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quiz2->id,
        ]);

        $response = $this->getJson('/api/quizzes?sort=-title&filter[myQuizzes]=1');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz2->title, $quiz1->title], $titles);
        $response->assertJsonMissing(['title' => $quiz3->title]);
    }

    public function test_sorting_by_popularity_descending_and_filter_by_not_completed_quizzes()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $quiz1 = Quiz::factory()->create(['total_attempts' => 20]);
        $quiz2 = Quiz::factory()->create(['total_attempts' => 10]);
        $quiz3 = Quiz::factory()->create(['total_attempts' => 50]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quiz3->id,
        ]);

        $response = $this->getJson('/api/quizzes?sort=-total_attempts&filter[notCompleted]=1');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz1->title, $quiz2->title], $titles);
        $response->assertJsonMissing(['title' => $quiz3->title]);
    }

    public function test_sorting_by_created_at_ascending_and_filter_by_category()
    {
        $category = Category::factory()->create();

        $quiz1 = Quiz::factory()->hasAttached($category)->create(['created_at' => now()]);
        $quiz2 = Quiz::factory()->hasAttached($category)->create(['created_at' => now()->subDay()]);
        $quiz3 = Quiz::factory()->create(['created_at' => now()->subDays(2)]);

        $response = $this->getJson("/api/quizzes?sort=created_at&filter[category_id]={$category->id}");

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz2->title, $quiz1->title], $titles);
        $response->assertJsonMissing(['title' => $quiz3->title]);
    }

    public function test_sorting_by_created_at_descending_and_filter_by_level()
    {
        $level = Level::factory()->create();

        $quiz1 = Quiz::factory()->for($level)->create(['created_at' => now()]);
        $quiz2 = Quiz::factory()->for($level)->create(['created_at' => now()->subDay()]);
        $quiz3 = Quiz::factory()->create(['created_at' => now()->subDays(2)]);

        $response = $this->getJson("/api/quizzes?sort=-created_at&filter[level_id]={$level->id}");

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$quiz1->title, $quiz2->title], $titles);
        $response->assertJsonMissing(['title' => $quiz3->title]);
    }

    public function test_filter_all_and_sorting()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $level = Level::factory()->create();
        $category = Category::factory()->create();

        $matchingQuiz1 = Quiz::factory()->hasAttached($category)->for($level)->create(['title' => 'Geography with all filters 1']);
        $matchingQuiz2 = Quiz::factory()->hasAttached($category)->for($level)->create(['title' => 'Geography with all filters 2']);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $matchingQuiz1->id,
        ]);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $matchingQuiz2->id,
        ]);

        $wrongTitleQuiz = Quiz::factory()->hasAttached($category)->for($level)->create(['title' => 'History quiz']);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $wrongTitleQuiz->id,
        ]);

        $quizWithoutLevel = Quiz::factory()->hasAttached($category)->create(['title' => 'Geography without level']);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizWithoutLevel->id,
        ]);

        $quizWithoutCategory = Quiz::factory()->for($level)->create(['title' => 'Geography without category']);

        QuizResult::factory()->create([
            'user_id' => $user->id,
            'quiz_id' => $quizWithoutCategory->id,
        ]);

        $quizNotCompleted = Quiz::factory()->hasAttached($category)->for($level)->create(['title' => 'Geography not completed']);

        $response = $this->getJson("/api/quizzes?sort=title&filter[title]=grap&filter[myQuizzes]=1&filter[category_id]={$category->id}&filter[level_id]={$level->id}");

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');

        $this->assertEquals([$matchingQuiz1->title, $matchingQuiz2->title], $titles);

        $response->assertJsonMissing(['title' => $quizNotCompleted->title]);
        $response->assertJsonMissing(['title' => $quizWithoutLevel->title]);
        $response->assertJsonMissing(['title' => $quizWithoutCategory->title]);
        $response->assertJsonMissing(['title' => $wrongTitleQuiz->title]);
    }
}
