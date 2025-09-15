<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ge_render_event_card( $post_id ) {
	$title = get_the_title( $post_id );
	$url   = get_permalink( $post_id );

	static $has_acf = null;
	if ( $has_acf === null ) {
		$has_acf = function_exists( 'get_field' );
	}

	$data_raw    = $has_acf ? get_field( 'data_evento', $post_id )          : get_post_meta( $post_id, 'data_evento', true );
	$local       = $has_acf ? get_field( 'local_evento', $post_id )         : get_post_meta( $post_id, 'local_evento', true );
	$organizador = $has_acf ? get_field( 'organizador_evento', $post_id )   : get_post_meta( $post_id, 'organizador_evento', true );

	$data_fmt = '';
	if ( $data_raw && strlen( $data_raw ) === 8 ) {
		$ts = strtotime( substr( $data_raw, 0, 4 ) . '-' . substr( $data_raw, 4, 2 ) . '-' . substr( $data_raw, 6, 2 ) );
		if ( $ts ) {
			$data_fmt = wp_date( 'd/m/Y', $ts );
		}
	}


	if ( has_post_thumbnail( $post_id ) ) {
		$thumb = '<div class="w-full aspect-[16/9] overflow-hidden border-b border-slate-200">' .
			get_the_post_thumbnail(
				$post_id,
				'medium_large',
				[
					'class'   => 'w-full h-full object-cover', 
					'alt'     => esc_attr( $title ),
					'loading' => 'lazy',
				]
			) .
		'</div>';
	} else {
		$thumb = '<div class="w-full aspect-[16/9] bg-slate-100 flex items-center justify-center text-slate-400 text-sm border-b border-slate-200">'
			. esc_html__( 'Sem imagem', 'gestor-eventos' ) .
		'</div>';
	}

	ob_start(); ?>
	<article class="bg-white rounded-2xl shadow border border-slate-200 overflow-hidden flex flex-col transition hover:shadow-lg hover:-translate-y-0.5">
		<a href="<?php echo esc_url( $url ); ?>" class="block"><?php echo $thumb; ?></a>
		<div class="p-5 flex flex-col gap-2">
			<h3 class="text-lg font-semibold leading-snug">
				<a href="<?php echo esc_url( $url ); ?>" class="hover:underline"><?php echo esc_html( $title ); ?></a>
			</h3>
			<ul class="text-sm text-slate-600 space-y-1">
				<?php if ( $data_fmt ) : ?>
					<li><span class="font-medium"><?php esc_html_e( 'Data:', 'gestor-eventos' ); ?></span> <?php echo esc_html( $data_fmt ); ?></li>
				<?php endif; ?>
				<?php if ( $local ) : ?>
					<li><span class="font-medium"><?php esc_html_e( 'Local:', 'gestor-eventos' ); ?></span> <?php echo esc_html( $local ); ?></li>
				<?php endif; ?>
				<?php if ( $organizador ) : ?>
					<li><span class="font-medium"><?php esc_html_e( 'Organizador:', 'gestor-eventos' ); ?></span> <?php echo esc_html( $organizador ); ?></li>
				<?php endif; ?>
			</ul>
		</div>
		<div class="px-5 pb-5 mt-auto">
			<a href="<?php echo esc_url( $url ); ?>"
			   class="inline-block text-sm font-medium underline decoration-slate-400 underline-offset-2 hover:opacity-80"
			   aria-label="<?php echo esc_attr( sprintf( __( 'Ver detalhes de %s', 'gestor-eventos' ), $title ) ); ?>">
				<?php esc_html_e( 'Ver detalhes', 'gestor-eventos' ); ?>
			</a>
		</div>
	</article>
	<?php
	return ob_get_clean();
}
