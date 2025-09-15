<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<?php while ( have_posts() ) : the_post();
	$id    = get_the_ID();
	$title = get_the_title();

	$has_acf    = function_exists( 'get_field' );
	$data_raw    = $has_acf ? get_field( 'data_evento', $id )        : get_post_meta( $id, 'data_evento', true );
	$local       = $has_acf ? get_field( 'local_evento', $id )       : get_post_meta( $id, 'local_evento', true );
	$organizador = $has_acf ? get_field( 'organizador_evento', $id ) : get_post_meta( $id, 'organizador_evento', true );

	$data_fmt = '';
	if ( $data_raw && strlen( $data_raw ) === 8 ) {
		$ts = strtotime( substr( $data_raw, 0, 4 ) . '-' . substr( $data_raw, 4, 2 ) . '-' . substr( $data_raw, 6, 2 ) );
		if ( $ts ) {
			$data_fmt = wp_date( 'd/m/Y', $ts );
		}
	}
?>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="w-full flex justify-center">
			<div class="w-full max-w-[1200px] rounded-2xl overflow-hidden border-b border-slate-200">
				<?php the_post_thumbnail( 'full', [
					'class'    => 'w-full h-[40vh] md:h-[50vh] object-cover block',
					'loading'  => 'eager',
					'decoding' => 'async',
					'alt'      => esc_attr( $title ),
				] ); ?>
			</div>
		</div>
	<?php endif; ?>

	<main class="w-full max-w-[1200px] mx-auto px-4 md:px-6 py-8 md:py-12" role="main">
		<header>
			<h1 class="text-3xl md:text-5xl font-bold leading-tight mt-2"><?php echo esc_html( $title ); ?></h1>
			<?php if ( $data_fmt ) : ?>
				<p class="text-slate-600 mt-3"><?php echo esc_html( $data_fmt ); ?></p>
			<?php endif; ?>
			<hr class="mt-6 border-slate-200" />
		</header>

		<?php if ( get_the_content() ) : ?>
			<div class="mt-8 prose max-w-none">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>

		<section class="mt-10 rounded-xl border border-slate-200 shadow-sm p-6 bg-white">
			<h2 class="text-base font-semibold mb-3"><?php esc_html_e( 'Informações do Evento', 'gestor-eventos' ); ?></h2>
			<ul class="text-sm text-slate-700 space-y-2">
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
		</section>

		<?php

        $home = home_url( '/' );
        

        $compute_fallback = function() use ( $home ) {
        	if ( $p = get_page_by_path( 'eventos' ) ) {
        		return get_permalink( $p->ID );
        	}
        	$front_id = (int) get_option( 'page_on_front' );
        	if ( $front_id ) {
        		$front = get_post( $front_id );
        		if ( $front && has_shortcode( (string) $front->post_content, 'eventos_futuros' ) ) {
        			return get_permalink( $front_id );
        		}
        	}
        	return $home;
        };
        
        $back = $home;
        $ref  = wp_get_referer();
        
        if ( $ref ) {
        	$home_host = parse_url( $home, PHP_URL_HOST );
        	$ref_host  = parse_url( $ref,  PHP_URL_HOST );
        
        	if ( $home_host && $ref_host && $home_host === $ref_host ) {
        		
        		$ref_is_eventos_single = false;
        
        		$ref_id = url_to_postid( $ref );
        		if ( $ref_id ) {
        			$ref_is_eventos_single = ( get_post_type( $ref_id ) === 'eventos' );
        		} else {
        			
        			$ref_path = (string) parse_url( $ref, PHP_URL_PATH );
        			if ( preg_match( '#/eventos/[^/]+/?$#', $ref_path ) ) {
        				$ref_is_eventos_single = true;
        			}
        		}
        
        		$back = $ref_is_eventos_single ? $compute_fallback() : $ref;
        	} else {
        		
        		$back = $compute_fallback();
        	}
        } else {
        	
        	$back = $compute_fallback();
        }
        ?>
        
        <!-- Navegação -->
        <nav class="grid grid-cols-3 items-center mt-10 evento-nav"
             aria-label="<?php echo esc_attr__( 'Navegação entre eventos', 'gestor-eventos' ); ?>">
        	<div class="justify-self-start">
        		<?php previous_post_link( '%link', '← ' . esc_html__( 'Evento anterior', 'gestor-eventos' ) ); ?>
        	</div>
        
        	<div class="justify-self-center">
        		<a href="<?php echo esc_url( $back ); ?>"
        		   class="inline-block px-4 py-2 rounded-full border border-slate-200 hover:bg-slate-50 transition"
        		   onclick="try{if(document.referrer){var r=new URL(document.referrer);if(r.host===location.host && !/\/eventos\/[^\/]+\/?$/.test(r.pathname)){history.back();return false;}}}catch(e){}">
        			<?php esc_html_e( 'Voltar', 'gestor-eventos' ); ?>
        		</a>
        	</div>
        
        	<div class="justify-self-end">
        		<?php next_post_link( '%link', esc_html__( 'Próximo evento', 'gestor-eventos' ) . ' →' ); ?>
        	</div>
        </nav>

	</main>
<?php endwhile; get_footer();
