<?php

/**
 * A single course loop rating
 *
 * @package Tutor\Templates
 * @subpackage CourseLoopPart
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.4.3
 */

if (!defined('ABSPATH')) {
    exit;
}

$class = isset($class) ? ' ' . $class : ' tutor-mb-8';
$course_id       = get_the_ID();
// $course_categories     = get_tutor_course_categories($course_id);
?>

<?php
	$course_categories = get_tutor_course_categories();
	if(is_array($course_categories) && count($course_categories)){
        foreach ($course_categories as $course_category){
            $category_name = $course_category->name;
            $category_link = get_term_link($course_category->term_id);
            echo "<a class='courses__item-tag' href='$category_link'>$category_name</a>";
        }
	}
?>