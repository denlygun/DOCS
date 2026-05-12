<?php

namespace models;

use core\Model;
use core\Core;

class Reviews extends \core\Model
{
    protected static $tableName = "reviews";
    protected static $primaryKey = "review_id";

    public static function CreateReview($customerId, $title, $content, $rating)
    {
        try {
            error_log("Reviews::CreateReview() - Starting with params:");
            error_log("  - UserID: $customerId");
            error_log("  - Title: '$title'");
            error_log("  - Content length: " . strlen($content));
            error_log("  - Rating: $rating");

            if (empty($customerId) || empty($title) || empty($content) || empty($rating)) {
                error_log("Reviews::CreateReview() - Invalid parameters provided");
                return false;
            }

            $data = [
                'customer_id' => (int)$customerId,
                'title' => $title,
                'content' => $content,
                'rating' => (int)$rating,
                'created_at' => date('Y-m-d H:i:s')
            ];

            error_log("Reviews::CreateReview() - Data to insert: " . print_r($data, true));

            if (!Core::get()) {
                error_log("Reviews::CreateReview() - Core::get() returned null");
                return false;
            }

            if (!Core::get()->db) {
                error_log("Reviews::CreateReview() - Database connection is null");
                return false;
            }

            error_log("Reviews::CreateReview() - Database connection OK");
            error_log("Reviews::CreateReview() - Table name: " . self::$tableName);

            try {
                $testQuery = Core::get()->db->select(self::$tableName, 'review_id', null, null, 1);
                error_log("Reviews::CreateReview() - Table exists, test query returned " . count($testQuery) . " rows");
            } catch (\Exception $e) {
                error_log("Reviews::CreateReview() - Table test failed: " . $e->getMessage());
                return false;
            }

            $result = Core::get()->db->insert(self::$tableName, $data);

            error_log("Reviews::CreateReview() - Insert result type: " . gettype($result));
            error_log("Reviews::CreateReview() - Insert result value: " . var_export($result, true));

            if ($result === true || $result > 0) {
                $lastId = Core::get()->db->lastInsertId();
                error_log("Reviews::CreateReview() - Success! Last insert ID: " . $lastId);

                $verifyQuery = Core::get()->db->select(self::$tableName, '*', ['customer_id' => $customerId], 'created_at DESC', 1);
                if (!empty($verifyQuery)) {
                    error_log("Reviews::CreateReview() - Verification: Record found in database");
                    return true;
                } else {
                    error_log("Reviews::CreateReview() - Verification failed: Record not found after insert");
                    return false;
                }
            } else {
                error_log("Reviews::CreateReview() - Insert failed or returned false");

                if (method_exists(Core::get()->db, 'getError')) {
                    error_log("Reviews::CreateReview() - DB Error: " . Core::get()->db->getError());
                }

                return false;
            }
        } catch (\Exception $e) {
            error_log("Reviews::CreateReview() - Exception: " . $e->getMessage());
            error_log("Reviews::CreateReview() - Exception trace: " . $e->getTraceAsString());
            return false;
        }
    }

    public static function TestConnection()
    {
        try {
            error_log("Reviews::TestConnection() - Testing database connection");

            if (!Core::get()) {
                error_log("Reviews::TestConnection() - Core::get() is null");
                return false;
            }

            if (!Core::get()->db) {
                error_log("Reviews::TestConnection() - Core::get()->db is null");
                return false;
            }

            $result = Core::get()->db->select('customers', 'customer_id', null, null);
            error_log("Reviews::TestConnection() - Test query result count: " . count($result));

            return true;
        } catch (\Exception $e) {
            error_log("Reviews::TestConnection() - Exception: " . $e->getMessage());
            return false;
        }
    }

    public static function GetAllReviews($page = 1, $limit = 10)
    {
        try {
            error_log("Reviews::GetAllReviews() - Getting reviews for page $page with limit $limit");

            $reviews = Core::get()->db->select(
                self::$tableName,
                '*',
                null,
                'created_at DESC'
            );

            error_log("Reviews::GetAllReviews() - Found " . count($reviews) . " reviews");

            foreach ($reviews as &$review) {
                $review = self::enrichReviewData($review);
            }

            $offset = ($page - 1) * $limit;
            $result = array_slice($reviews, $offset, $limit);

            error_log("Reviews::GetAllReviews() - Returning " . count($result) . " reviews after pagination");

            return $result;
        } catch (\Exception $e) {
            error_log("Reviews::GetAllReviews() - Exception: " . $e->getMessage());
            return [];
        }
    }

    public static function GetReviewById($reviewId)
    {
        try {
            error_log("Reviews::GetReviewById() - Getting review with ID: $reviewId");

            $reviews = Core::get()->db->select(self::$tableName, '*', ['review_id' => $reviewId]);

            if (empty($reviews)) {
                error_log("Reviews::GetReviewById() - Review not found");
                return null;
            }

            error_log("Reviews::GetReviewById() - Review found, enriching data");
            $review = $reviews[0];
            return self::enrichReviewData($review);
        } catch (\Exception $e) {
            error_log("Reviews::GetReviewById() - Exception: " . $e->getMessage());
            return null;
        }
    }

    private static function enrichReviewData($review)
    {
        try {
            $customers = Core::get()->db->select('customers', '*', ['customer_id' => $review->customer_id]);
            if (!empty($customers)) {
                $customer = $customers[0];
                $review->firstname = $customer->firstname;
                $review->lastname = $customer->lastname;
                $review->login = $customer->login;
            } else {
                $review->firstname = 'Видалений';
                $review->lastname = 'користувач';
                $review->login = '';
            }

            $likes = Core::get()->db->select('review_reactions', '*', [
                'review_id' => $review->review_id,
                'reaction_type' => 'like'
            ]);
            $review->likes = count($likes);

            $dislikes = Core::get()->db->select('review_reactions', '*', [
                'review_id' => $review->review_id,
                'reaction_type' => 'dislike'
            ]);
            $review->dislikes = count($dislikes);

            return $review;
        } catch (\Exception $e) {
            error_log("Reviews::enrichReviewData() - Exception: " . $e->getMessage());
            return $review;
        }
    }

    public static function GetTotalCount()
    {
        try {
            $reviews = Core::get()->db->select(self::$tableName, 'review_id');
            $count = count($reviews);
            error_log("Reviews::GetTotalCount() - Total reviews: $count");
            return $count;
        } catch (\Exception $e) {
            error_log("Reviews::GetTotalCount() - Exception: " . $e->getMessage());
            return 0;
        }
    }

    public static function GetStatistics()
    {
        try {
            error_log("Reviews::GetStatistics() - Getting statistics");

            $reviews = Core::get()->db->select(self::$tableName, ['rating']);

            if (empty($reviews)) {
                error_log("Reviews::GetStatistics() - No reviews found");
                return (object)[
                    'total_reviews' => 0,
                    'average_rating' => 0,
                    'five_star' => 0,
                    'four_star' => 0,
                    'three_star' => 0,
                    'two_star' => 0,
                    'one_star' => 0
                ];
            }

            $totalReviews = count($reviews);
            $totalRating = 0;
            $starCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

            foreach ($reviews as $review) {
                $rating = (int)$review->rating;
                $totalRating += $rating;
                if (isset($starCounts[$rating])) {
                    $starCounts[$rating]++;
                }
            }

            $stats = (object)[
                'total_reviews' => $totalReviews,
                'average_rating' => $totalReviews > 0 ? $totalRating / $totalReviews : 0,
                'five_star' => $starCounts[5],
                'four_star' => $starCounts[4],
                'three_star' => $starCounts[3],
                'two_star' => $starCounts[2],
                'one_star' => $starCounts[1]
            ];

            error_log("Reviews::GetStatistics() - Statistics: " . print_r($stats, true));

            return $stats;
        } catch (\Exception $e) {
            error_log("Reviews::GetStatistics() - Exception: " . $e->getMessage());
            return null;
        }
    }
    public static function GetUserReaction($reviewId, $customerId)
    {
        try {
            $result = Core::get()->db->select('review_reactions', '*', [
                'review_id' => $reviewId,
                'customer_id' => $customerId
            ]);

            return !empty($result) ? $result[0] : null;
        } catch (\Exception $e) {
            error_log("Error getting user reaction: " . $e->getMessage());
            return null;
        }
    }

    public static function AddReaction($reviewId, $customerId, $reactionType)
    {
        try {
            $existingReaction = self::GetUserReaction($reviewId, $customerId);

            if ($existingReaction) {
                if ($existingReaction->reaction_type === $reactionType) {
                    return self::RemoveReaction($reviewId, $customerId);
                } else {
                    return self::UpdateReaction($reviewId, $customerId, $reactionType);
                }
            } else {
                $data = [
                    'review_id' => $reviewId,
                    'customer_id' => $customerId,
                    'reaction_type' => $reactionType,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $result = Core::get()->db->insert('review_reactions', $data);
                return $result > 0;
            }
        } catch (\Exception $e) {
            error_log("Error adding reaction: " . $e->getMessage());
            return false;
        }
    }

    private static function RemoveReaction($reviewId, $customerId)
    {
        try {
            $result = Core::get()->db->delete('review_reactions', [
                'review_id' => $reviewId,
                'customer_id' => $customerId
            ]);
            return $result > 0;
        } catch (\Exception $e) {
            error_log("Error removing reaction: " . $e->getMessage());
            return false;
        }
    }

    private static function UpdateReaction($reviewId, $customerId, $reactionType)
    {
        try {
            $result = Core::get()->db->update('review_reactions',
                ['reaction_type' => $reactionType],
                ['review_id' => $reviewId, 'customer_id' => $customerId]
            );
            return $result > 0;
        } catch (\Exception $e) {
            error_log("Error updating reaction: " . $e->getMessage());
            return false;
        }
    }

}