<?php
/**
 * Videa na titulní straně bez pluginu.
 *
 * Zdroj: RSS kanálu YouTube (Přizpůsobit → Naše pravda → Videa), nebo články z rubriky „Videa“
 * s odkazem na YouTube v textu. Na stránce je jen náhledový obrázek; přehrávač YouTube se načte
 * až po kliknutí. Stránka tak nestahuje stovky kB skriptů YouTube předem.
 *
 * @package nasepravda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Najde ID videa v odkazu YouTube.
 */
function np_youtube_id( $text ) {
	if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', (string) $text, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Seznam videí: [ id, title, url, date ]. Výsledek se drží hodinu v cache.
 */
function np_videos( $count = 4 ) {
	$channel = trim( (string) np_mod( 'np_yt_channel' ) );
	$key     = 'np_videos_' . md5( $channel . '|' . np_section_cat( 'video' ) . '|' . $count );
	$videos  = get_transient( $key );
	if ( false !== $videos ) {
		return $videos;
	}

	$videos = array();

	if ( $channel ) {
		include_once ABSPATH . WPINC . '/feed.php';
		$feed_url = apply_filters( 'np_youtube_feed_url', 'https://www.youtube.com/feeds/videos.xml?channel_id=' . rawurlencode( $channel ), $channel );
		$feed     = fetch_feed( $feed_url );
		if ( ! is_wp_error( $feed ) ) {
			foreach ( $feed->get_items( 0, $count ) as $item ) {
				$id = np_youtube_id( $item->get_permalink() );
				if ( $id ) {
					$videos[] = array(
						'id'    => $id,
						'title' => html_entity_decode( (string) $item->get_title(), ENT_QUOTES, 'UTF-8' ),
						'url'   => 'https://www.youtube.com/watch?v=' . $id,
						'date'  => (int) $item->get_date( 'U' ),
					);
				}
			}
		}
	}

	if ( ! $videos && np_section_cat( 'video' ) ) {
		foreach ( get_posts( array( 'cat' => np_section_cat( 'video' ), 'posts_per_page' => $count ) ) as $p ) {
			$id = np_youtube_id( $p->post_content );
			if ( $id ) {
				$videos[] = array(
					'id'    => $id,
					'title' => get_the_title( $p ),
					'url'   => get_permalink( $p ),
					'date'  => (int) get_post_time( 'U', true, $p ),
				);
			}
		}
	}

	// Při chybě zkusit znovu za 10 minut, jinak za hodinu.
	set_transient( $key, $videos, $videos ? HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS );
	return $videos;
}

/**
 * Náhled videa, který se po kliknutí změní na přehrávač (youtube-nocookie.com).
 */
function np_video_player( array $v, $big = false ) {
	$thumb = 'https://i.ytimg.com/vi/' . rawurlencode( $v['id'] ) . '/' . ( $big ? 'maxresdefault' : 'hqdefault' ) . '.jpg';
	printf(
		'<button type="button" class="yt" data-id="%1$s" aria-label="%2$s"><img src="%3$s" alt="" loading="lazy" decoding="async" width="%4$d" height="%5$d"%6$s><span class="yt-play" aria-hidden="true"></span></button>',
		esc_attr( $v['id'] ),
		/* translators: %s: video title */
		esc_attr( sprintf( __( 'Přehrát video: %s', 'nasepravda' ), $v['title'] ) ),
		esc_url( $thumb ),
		$big ? 1280 : 480,
		$big ? 720 : 360,
		$big ? ' onerror="this.onerror=null;this.src=this.src.replace(\'maxresdefault\',\'hqdefault\')"' : ''
	);
}

/**
 * Blok „Videa“ na titulní straně: jedno velké video a tři menší.
 */
function np_video_block() {
	$videos = np_videos( 4 );
	if ( ! $videos ) {
		return;
	}
	$main    = array_shift( $videos );
	$all_url = np_mod( 'np_youtube' ) ?: ( np_section_cat( 'video' ) ? get_category_link( np_section_cat( 'video' ) ) : '' );
	?>
	<section class="block videos" aria-labelledby="np-videos">
		<div class="wrap">
			<div class="sec-head"><h2 id="np-videos"><?php esc_html_e( 'Videa', 'nasepravda' ); ?></h2>
				<?php if ( $all_url ) : ?><a href="<?php echo esc_url( $all_url ); ?>"><?php esc_html_e( 'Všechna videa', 'nasepravda' ); ?>&nbsp;→</a><?php endif; ?>
			</div>
			<div class="video-grid">
				<article class="video-main">
					<?php np_video_player( $main, true ); ?>
					<h3 class="card-title"><a href="<?php echo esc_url( $main['url'] ); ?>"><?php echo esc_html( $main['title'] ); ?></a></h3>
					<?php if ( $main['date'] ) : ?><div class="meta"><?php echo esc_html( wp_date( 'j. n. Y', $main['date'] ) ); ?></div><?php endif; ?>
				</article>
				<?php if ( $videos ) : ?>
					<div class="video-list">
						<?php foreach ( $videos as $v ) : ?>
							<article class="video-item">
								<?php np_video_player( $v ); ?>
								<div>
									<h3 class="card-title"><a href="<?php echo esc_url( $v['url'] ); ?>"><?php echo esc_html( $v['title'] ); ?></a></h3>
									<?php if ( $v['date'] ) : ?><div class="meta"><?php echo esc_html( wp_date( 'j. n. Y', $v['date'] ) ); ?></div><?php endif; ?>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Vložená YouTube videa v článcích: místo těžkého přehrávače jen náhled, přehrávač po kliknutí.
 */
add_filter( 'embed_oembed_html', function ( $html, $url ) {
	$id = np_youtube_id( $url );
	if ( ! $id || is_admin() || wp_is_json_request() ) {
		return $html;
	}
	ob_start();
	np_video_player( array( 'id' => $id, 'title' => wp_strip_all_tags( (string) preg_replace( '/.*title="([^"]*)".*/s', '$1', $html ) ) ), true );
	return ob_get_clean();
}, 10, 2 );
