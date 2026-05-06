<?php $args = array(
/* translators: %s: стрілка навігації */
'prev_text' => sprintf( esc_html__( '%s older', 'pbt' ), '<span class="meta-nav">&larr;</span>' ),
/* translators: %s: стрілка навігації */
'next_text' => sprintf( esc_html__( 'newer %s', 'pbt' ), '<span class="meta-nav">&rarr;</span>' )
);
the_posts_navigation( $args );