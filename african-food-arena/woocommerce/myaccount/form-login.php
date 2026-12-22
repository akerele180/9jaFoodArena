<?php
/**
 * Login and registration.
 *
 * Overrides woocommerce/templates/myaccount/form-login.php
 *
 * @package afa
 * @version 9.9.0
 */

defined( 'ABSPATH' ) || exit;

$registration  = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$show_register = $registration && isset( $_POST['register'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
$hero          = afa_hero_image();

do_action( 'woocommerce_before_customer_login_form' );
?>
<div class="afa-auth<?php echo $registration ? ' has-register' : ''; ?><?php echo $show_register ? ' is-register' : ''; ?>" id="customer_login">

	<aside class="afa-auth__aside">
		<div class="afa-auth__media<?php echo $hero['is_art'] ? ' is-art' : ''; ?>">
			<img src="<?php echo esc_url( $hero['url'] ); ?>" alt="" width="360" height="360">
		</div>
		<h2><?php esc_html_e( 'Hot food, one tap away.', 'afa' ); ?></h2>
		<ul class="afa-auth__perks">
			<li><?php esc_html_e( 'Track your orders from kitchen to door', 'afa' ); ?></li>
			<li><?php esc_html_e( 'Check out faster with your details saved', 'afa' ); ?></li>
			<li><?php esc_html_e( 'Order your favourites again in a tap', 'afa' ); ?></li>
		</ul>
	</aside>

	<div class="afa-auth__main">

		<?php if ( $registration ) : ?>
			<div class="afa-auth__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Account', 'afa' ); ?>">
				<button type="button" role="tab" id="afa-tab-login" aria-controls="afa-panel-login" aria-selected="true" data-afa-tab="login"><?php esc_html_e( 'Log in', 'afa' ); ?></button>
				<button type="button" role="tab" id="afa-tab-register" aria-controls="afa-panel-register" aria-selected="false" data-afa-tab="register"><?php esc_html_e( 'Create account', 'afa' ); ?></button>
			</div>
		<?php endif; ?>

		<section class="afa-auth__panel" id="afa-panel-login" data-afa-panel="login"<?php echo $registration ? ' role="tabpanel" aria-labelledby="afa-tab-login"' : ''; ?>>
			<h1><?php esc_html_e( 'Welcome back', 'afa' ); ?></h1>
			<p class="afa-auth__sub"><?php esc_html_e( 'Log in to see your orders and check out faster.', 'afa' ); ?></p>

			<form class="woocommerce-form woocommerce-form-login login" method="post" novalidate>
				<?php do_action( 'woocommerce_login_form_start' ); ?>

				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
					<label for="username"><?php esc_html_e( 'Username or email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore ?>" required aria-required="true" />
				</p>
				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
					<label for="password"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
					<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
				</p>

				<?php do_action( 'woocommerce_login_form' ); ?>

				<p class="form-row">
					<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
						<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'Remember me', 'woocommerce' ); ?></span>
					</label>
					<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
					<button type="submit" class="woocommerce-button button woocommerce-form-login__submit" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php esc_html_e( 'Log in', 'woocommerce' ); ?></button>
				</p>
				<p class="woocommerce-LostPassword lost_password">
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'woocommerce' ); ?></a>
				</p>

				<?php do_action( 'woocommerce_login_form_end' ); ?>
			</form>
			<?php if ( $registration ) : ?>
				<p class="afa-auth__switch"><?php esc_html_e( 'New here?', 'afa' ); ?> <button type="button" data-afa-switch="register"><?php esc_html_e( 'Create an account', 'afa' ); ?></button></p>
			<?php endif; ?>
		</section>

		<?php if ( $registration ) : ?>
			<section class="afa-auth__panel" id="afa-panel-register" data-afa-panel="register" role="tabpanel" aria-labelledby="afa-tab-register">
				<h2><?php esc_html_e( 'Create your account', 'afa' ); ?></h2>
				<p class="afa-auth__sub"><?php esc_html_e( 'It takes a minute, and your next order is faster.', 'afa' ); ?></p>

				<form method="post" class="woocommerce-form woocommerce-form-register register" novalidate <?php do_action( 'woocommerce_register_form_tag' ); ?>>
					<?php do_action( 'woocommerce_register_form_start' ); ?>

					<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
						<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
							<label for="reg_username"><?php esc_html_e( 'Username', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
							<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore ?>" required aria-required="true" />
						</p>
					<?php endif; ?>

					<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
						<label for="reg_email"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
						<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) && is_string( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore ?>" required aria-required="true" />
					</p>

					<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
						<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
							<label for="reg_password"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
							<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" />
						</p>
					<?php else : ?>
						<p class="afa-auth__hint"><?php esc_html_e( 'A link to set your password will be sent to your email address.', 'woocommerce' ); ?></p>
					<?php endif; ?>

					<?php do_action( 'woocommerce_register_form' ); ?>

					<p class="woocommerce-form-row form-row">
						<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
						<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php esc_html_e( 'Create account', 'afa' ); ?></button>
					</p>

					<?php do_action( 'woocommerce_register_form_end' ); ?>
				</form>
				<p class="afa-auth__switch"><?php esc_html_e( 'Already have an account?', 'afa' ); ?> <button type="button" data-afa-switch="login"><?php esc_html_e( 'Log in', 'afa' ); ?></button></p>
			</section>
		<?php endif; ?>

	</div>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
