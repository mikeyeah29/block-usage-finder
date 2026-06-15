<?php
/**
 * Plugin Name: Block Usage Finder
 */

add_action('admin_menu', function () {
	add_management_page(
		'Block Usage Finder',
		'Block Usage Finder',
		'manage_options',
		'block-usage-finder',
		'buf_render_admin_page'
	);
});

function buf_render_admin_page() {
	global $wpdb;

	$block_name = isset($_GET['block_name'])
		? sanitize_text_field(wp_unslash($_GET['block_name']))
		: '';

	?>
	<div class="wrap">
		<h1>Block Usage Finder</h1>

		<form method="get">
			<input type="hidden" name="page" value="block-usage-finder">

			<p>
				<label for="block_name">Block name</label><br>
				<input
					type="text"
					id="block_name"
					name="block_name"
					value="<?php echo esc_attr($block_name); ?>"
					placeholder="acf/testimonial-slider"
					style="width: 400px;"
				>
			</p>

			<?php submit_button('Find usage'); ?>
		</form>

		<?php
		if ($block_name) {
			$search = '<!-- wp:' . $block_name;

			$results = $wpdb->get_results(
				$wpdb->prepare(
					"
					SELECT ID, post_title, post_type, post_status
					FROM {$wpdb->posts}
					WHERE post_content LIKE %s
					AND post_type NOT IN ('revision', 'nav_menu_item')
					ORDER BY post_type, post_title
					",
					'%' . $wpdb->esc_like($search) . '%'
				)
			);

			echo '<h2>Results</h2>';

			if ($results) {
				echo '<table class="widefat striped">';
				echo '<thead><tr>';
				echo '<th>Title</th>';
				echo '<th>Type</th>';
				echo '<th>Status</th>';
				echo '<th>Edit</th>';
				echo '<th>View</th>';
				echo '</tr></thead><tbody>';

				foreach ($results as $post) {
					$edit_link = get_edit_post_link($post->ID);
					$view_link = get_permalink($post->ID);

					echo '<tr>';
					echo '<td>' . esc_html($post->post_title ?: '(no title)') . '</td>';
					echo '<td>' . esc_html($post->post_type) . '</td>';
					echo '<td>' . esc_html($post->post_status) . '</td>';
					echo '<td><a href="' . esc_url($edit_link) . '">Edit</a></td>';
					echo '<td><a href="' . esc_url($view_link) . '" target="_blank">View</a></td>';
					echo '</tr>';
				}

				echo '</tbody></table>';
			} else {
				echo '<p>No usage found.</p>';
			}
		}
		?>
	</div>
	<?php
}