<?php
add_theme_support('title-tag');
function wpportfolio_load_scripts()
{
	// Bootstrap CSS
	wp_enqueue_style(
		'bootstrap-css',
		get_template_directory_uri() . '/assets/css/bootstrap.min.css',
		[],
		'5.3'
	);

	// Style Fontawesome
	wp_enqueue_style(
		'fontawesome',
		get_template_directory_uri() . '/assets/fontawesome/css/all.min.css',
		[],
		'7.1.0',
		'all'
	);
	// Style
	wp_enqueue_style(
		'wpportfolio-style',
		get_stylesheet_uri(),
		[],
		filemtime(get_template_directory() . '/style.css'),
		'all'
	);
	//Fonte Roboto
	wp_enqueue_style(
		'google-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap',
		[],
		null
	);
	// JS adicional
	wp_enqueue_script(
		'wp_scripts_custom',
		get_template_directory_uri() . '/assets/js/custom.js',
		[],
		'1.0',
		true
	);
	// Bootstrap JS
	wp_enqueue_script(
		'bootstrap-js',
		get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js',
		[],
		'5.3',
		true
	);
}
add_action('wp_enqueue_scripts', 'wpportfolio_load_scripts');

function renderMenu(array $items)
{
	foreach ($items as $label => $data) {

		$url = $data['url'] ?? '#';

		echo '<li class="nav-item"><a class="nav-link " title="' . esc_html($label) . '" href="' . esc_url($url) . '">';
		echo esc_html($label);
		echo '</a></li>';
	}
}
function renderExper(array $items)
{
	foreach ($items as $cargo => $data) {
?>
		<div class="col-md-6 col-12 p-3">
			<div class="bg-dark card__skills rounded-3 w-100 border-1 p-4 h-100">

				<h3 class="mb-1"><?= esc_html($cargo); ?></h3>
				<span class="text-muted d-block mb-2">
					<?= esc_html($data['empresa']); ?> • <?= esc_html($data['tempo']); ?>
				</span>

				<ul class="list-unstyled mt-3">
					<?php foreach ($data['detalhes'] as $item): ?>
						<li class="mb-2">
							<i class="fas fa-star  me-2"></i>
							<?= esc_html($item); ?>
						</li>
					<?php endforeach; ?>
				</ul>

			</div>
		</div>
<?php
	}
}
