<?php
// Helpers file – აქ გაჩნდება დამხმარე PHP ფუნქციები

/**
 * Simple function for printing arrays safely
 */
function debug($data) {
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

/**
 * Get full content array
 */
function getContent() {
    global $siteContent;
    return $siteContent;
}