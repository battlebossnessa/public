<?php
/*
Template Name: Events Feed
*/
get_header(); 
?>

<div class="events-feed" style="max-width:800px; margin:0 auto; padding:20px;">
  <h1>Upcoming Events</h1>

  <?php
  // Load the JSON file
  $json_file = get_stylesheet_directory() . '/sample_events.json';
  if (file_exists($json_file)) {
      $events = json_decode(file_get_contents($json_file), true);

      if ($events && is_array($events)) {
          // Sort by date ascending
          usort($events, function($a, $b) {
              return strtotime($a['date']) - strtotime($b['date']);
          });

          echo '<ul style="list-style:none; padding:0;">';
          foreach ($events as $event) {
              echo '<li style="margin-bottom:20px; border-bottom:1px solid #ccc; padding-bottom:10px;">';
              echo '<strong>' . esc_html($event['title']) . '</strong><br>';
              echo 'Date: ' . esc_html($event['date']) . '<br>';
              echo 'Location: ' . esc_html($event['location']);
              echo '</li>';
          }
          echo '</ul>';

      } else {
          echo '<p>No events found or JSON invalid.</p>';
      }

  } else {
      echo '<p>Events file not found.</p>';
  }
  ?>
</div>

<?php get_footer(); ?>
