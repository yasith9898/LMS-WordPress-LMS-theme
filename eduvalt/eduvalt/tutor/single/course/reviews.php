<?php

/**
 * Template for displaying course reviews
 *
 * @package Tutor\Templates
 * @subpackage Single\Course
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.0.0
 */

use TUTOR\Input;

$disable = !get_tutor_option('enable_course_review');
if ($disable) {
    return;
}

global $is_enrolled, $course_rating;

$per_page     = tutor_utils()->get_option('pagination_per_page', 10);
$current_page = max(1, Input::post('current_page', 0, Input::TYPE_INT));
$offset       = ($current_page - 1) * $per_page;

$current_user_id = get_current_user_id();
$course_id       = Input::post('course_id', get_the_ID(), Input::TYPE_INT);
$reviews         = tutor_utils()->get_course_reviews($course_id, $offset, $per_page, false, array('approved'), $current_user_id);
$reviews_total   = tutor_utils()->get_course_reviews($course_id, null, null, true, array('approved'), $current_user_id);
$my_rating       = tutor_utils()->get_reviews_by_user(0, 0, 150, false, $course_id, array('approved', 'hold'));

if (Input::has('course_id')) {
    // It's load more.
    tutor_load_template('single.course.reviews-loop', array('reviews' => $reviews));
    return;
}

/**
 * Global $is_enrolled, $course_rating get null for third party
 * who only include this file without single-course.php file.
 *
 * @since 2.1.9
 */
if (is_null($is_enrolled)) {
    $is_enrolled = tutor_utils()->is_enrolled($course_id, $current_user_id);
}

if (is_null($course_rating)) {
    $course_rating = tutor_utils()->get_course_rating($course_id);
}

do_action('tutor_course/single/enrolled/before/reviews');
?>

<div class="tutor-pagination-wrapper-replaceable">
    <h3 class="title ">
        <?php
        $review_title = apply_filters('tutor_course_reviews_section_title', __('Student Ratings & Reviews', 'eduvalt'));
        echo esc_html($review_title, 'eduvalt');
        ?>
    </h3>

    <?php if (!is_array($reviews) || !count($reviews)) : ?>
        <?php tutor_utils()->tutor_empty_state(__('No Review Yet', 'eduvalt')); ?>
    <?php else : ?>
        <div class="course-rate">
            <div class="course-rate__summary">
                <div class="course-rate__summary-value">
                    <?php echo number_format($course_rating->rating_avg, 1); ?>
                </div>

                <div class="course-rate__summary-stars">
                    <?php tutor_utils()->star_rating_generator_v2($course_rating->rating_avg, null, false, '', 'lg'); ?>
                </div>

                <div class="course-rate__summary-text">
                    <?php esc_html_e('Total ', 'eduvalt'); ?>
                    <?php echo esc_html($reviews_total); ?>
                    <?php echo esc_html(_n(' Rating', ' Ratings', count($reviews), 'eduvalt')); ?>
                </div>
            </div>

            <div class="course-rate__details">
                <div class="tutor-review-summary-ratings">
                    <?php foreach ($course_rating->count_by_value as $key => $value) : ?>
                        <?php $rating_count_percent = ($value > 0) ? ($value * 100) / $course_rating->rating_count : 0; ?>
                        <div class="course-rate__details-row">
                            <div class="course-rate__details-row-star">
                                <?php echo esc_html($key); ?>
                                <i class="fas fa-star"></i>
                            </div>

                            <div class="course-rate__details-row-value">
                                <div class="tutor-progress-bar tutor-ratings-progress-bar rating-gray" style="--tutor-progress-value: <?php echo esc_attr($rating_count_percent); ?>%">
                                    <span class="tutor-progress-value rating" area-hidden="true"></span>
                                </div>
                                <span class="rating-count"><?php printf(esc_html(_n('%s', '%s', 0 == $value ? 1 : $value, 'eduvalt')), number_format_i18n($value)); ?></span>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div id="course-reviews" class="tutor-reviews tutor-card-list tutor-pagination-content-appendable">
            <?php tutor_load_template('single.course.reviews-loop', array('reviews' => $reviews)); ?>
        </div>
    <?php endif; ?>

    <div class="tutor-row tutor-mt-40 tutor-mb-20">
        <div class="tutor-col">
            <?php if ($is_enrolled) : ?>
                <button class="tutor-btn tutor-btn-primary write-course-review-link-btn">
                    <i class="tutor-icon-star-line tutor-mr-8"></i>
                    <?php
                    $is_new = !$my_rating || empty($my_rating->rating) || empty($my_rating->comment_content);
                    $is_new ? esc_html_e('Write a review', 'eduvalt') : esc_html_e('Edit review', 'eduvalt');
                    ?>
                </button>
            <?php endif; ?>
        </div>

        <div class="tutor-col-auto">
            <?php
            $pagination_data              = array(
                'total_items' => $reviews_total,
                'per_page'    => $per_page,
                'paged'       => $current_page,
                'layout'      => array(
                    'type'           => 'load_more',
                    'load_more_text' => __('Load More', 'eduvalt'),
                ),
                'ajax'        => array(
                    'action'    => 'tutor_single_course_reviews_load_more',
                    'course_id' => $course_id,
                ),
            );
            $pagination_template_frontend = tutor()->path . 'templates/dashboard/elements/pagination.php';
            tutor_load_template_from_custom_path($pagination_template_frontend, $pagination_data);
            ?>
        </div>
    </div>
</div>

<?php if ($is_enrolled) : ?>
    <div class="tutor-course-enrolled-review-wrap tutor-pt-16">
        <div class="tutor-write-review-form" style="display: none;">
            <form method="post">
                <div class="tutor-star-rating-container">
                    <input type="hidden" name="course_id" value="<?php echo esc_attr($course_id); ?>" />
                    <input type="hidden" name="review_id" value="<?php echo esc_attr($my_rating ? $my_rating->comment_ID : ''); ?>" />
                    <input type="hidden" name="action" value="tutor_place_rating" />
                    <div class="tutor-form-group">
                        <div class="tutor-ratings tutor-ratings-lg tutor-ratings-selectable" tutor-ratings-selectable>
                            <?php
                            tutor_utils()->star_rating_generator(tutor_utils()->get_rating_value($my_rating ? $my_rating->rating : 0));
                            ?>
                        </div>
                    </div>
                    <div class="tutor-form-group">
                        <textarea name="review" placeholder="<?php esc_html_e('write a review', 'eduvalt'); ?>"><?php echo stripslashes($my_rating ? $my_rating->comment_content : ''); //phpcs:ignore
                                                                                                                ?></textarea>
                    </div>
                    <div class="tutor-form-group">
                        <button type="submit" class="tutor_submit_review_btn tutor-btn tutor-btn-primary">
                            <?php esc_html_e('Submit Review', 'eduvalt'); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php do_action('tutor_course/single/enrolled/after/reviews'); ?>