<?php
/**
 * Lead forms: Sell Your Property, Partner With Us, Contractor Application, Contact.
 *
 * Submissions are validated, stored as private "Submissions" in wp-admin and emailed to the team.
 *
 * @package feran-waju
 */

defined( 'ABSPATH' ) || exit;

function fw_forms() {
	return array(
		'sell'    => array(
			'label'  => __( 'Sell Your Property', 'feran-waju' ),
			'submit' => __( 'Submit Property', 'feran-waju' ),
			'success_title' => __( 'Thank you — we have received your property details.', 'feran-waju' ),
			'success_text'  => __( 'Our team will review your submission and reach out if the property aligns with our current focus. Submission does not guarantee an offer.', 'feran-waju' ),
			'fields' => array(
				'h_contact'     => array( 'label' => __( 'Your details', 'feran-waju' ), 'type' => 'heading' ),
				'name'          => array( 'label' => __( 'Full name', 'feran-waju' ), 'type' => 'text', 'required' => true, 'autocomplete' => 'name' ),
				'email'         => array( 'label' => __( 'Email', 'feran-waju' ), 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ),
				'phone'         => array( 'label' => __( 'Phone', 'feran-waju' ), 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ),
				'relationship'  => array( 'label' => __( 'I am the', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Property owner', 'Agent / representative', 'Developer / investor', 'Other' ) ),
				'h_property'    => array( 'label' => __( 'The property', 'feran-waju' ), 'type' => 'heading' ),
				'property_type' => array( 'label' => __( 'Opportunity type', 'feran-waju' ), 'type' => 'select', 'required' => true, 'full' => true, 'options' => array( 'Vacant land / lot', 'Tear-down', 'Renovation opportunity (home needing repairs)', 'Residential development site', 'Single-family home', 'Duplex / multifamily', 'Townhome', 'Other' ) ),
				'address'       => array( 'label' => __( 'Property address or parcel location', 'feran-waju' ), 'type' => 'text', 'required' => true, 'full' => true, 'autocomplete' => 'street-address', 'placeholder' => __( 'Street address, or nearest cross streets / parcel ID for land', 'feran-waju' ) ),
				'city'          => array( 'label' => __( 'City', 'feran-waju' ), 'type' => 'text', 'required' => true, 'autocomplete' => 'address-level2' ),
				'zip'           => array( 'label' => __( 'ZIP code', 'feran-waju' ), 'type' => 'text', 'required' => true, 'autocomplete' => 'postal-code', 'inputmode' => 'numeric' ),
				'lot_size'      => array( 'label' => __( 'Lot size or acreage', 'feran-waju' ), 'type' => 'text', 'placeholder' => __( 'e.g. 0.25 acre, 50 × 150 ft', 'feran-waju' ) ),
				'zoning'        => array( 'label' => __( 'Zoning (if known)', 'feran-waju' ), 'type' => 'text', 'placeholder' => __( 'e.g. R-7.5(A), MF-2', 'feran-waju' ) ),
				'condition'     => array( 'label' => __( 'Current condition', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Vacant land — no structures', 'Move-in ready', 'Needs minor repairs', 'Needs major repairs', 'Tear-down / uninhabitable', 'Not sure' ) ),
				'occupancy'     => array( 'label' => __( 'Occupancy', 'feran-waju' ), 'type' => 'select', 'options' => array( 'Vacant', 'Owner-occupied', 'Tenant-occupied', 'Not applicable (land)' ) ),
				'utilities'     => array( 'label' => __( 'Utilities', 'feran-waju' ), 'type' => 'select', 'options' => array( 'Connected / available at the site', 'Available nearby', 'Not available', 'Not sure' ) ),
				'development'   => array( 'label' => __( 'Development potential', 'feran-waju' ), 'type' => 'select', 'options' => array( 'Single home', 'Duplex / 2–4 units', 'Townhomes / multiple lots', 'Subdivision or larger site', 'Not sure' ) ),
				'h_sale'        => array( 'label' => __( 'Sale details', 'feran-waju' ), 'type' => 'heading' ),
				'timeline'      => array( 'label' => __( 'Ideal timeline', 'feran-waju' ), 'type' => 'select', 'options' => array( 'As soon as possible', '1–3 months', '3–6 months', '6+ months', 'Just exploring' ) ),
				'price'         => array( 'label' => __( 'Asking price (optional)', 'feran-waju' ), 'type' => 'text', 'inputmode' => 'decimal' ),
				'message'       => array( 'label' => __( 'Tell us about the property', 'feran-waju' ), 'type' => 'textarea', 'full' => true, 'placeholder' => __( 'Bedrooms/bathrooms, known repairs, surveys or plans available, liens, access, anything else helpful.', 'feran-waju' ) ),
			),
		),
		'partner' => array(
			'label'  => __( 'Partner With Us', 'feran-waju' ),
			'submit' => __( 'Send Introduction', 'feran-waju' ),
			'success_title' => __( 'Thank you for reaching out.', 'feran-waju' ),
			'success_text'  => __( 'We appreciate your interest in working together. A member of our team will be in touch.', 'feran-waju' ),
			'fields' => array(
				'name'         => array( 'label' => __( 'Full name', 'feran-waju' ), 'type' => 'text', 'required' => true, 'autocomplete' => 'name' ),
				'company'      => array( 'label' => __( 'Company', 'feran-waju' ), 'type' => 'text', 'autocomplete' => 'organization' ),
				'email'        => array( 'label' => __( 'Email', 'feran-waju' ), 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ),
				'phone'        => array( 'label' => __( 'Phone', 'feran-waju' ), 'type' => 'tel', 'autocomplete' => 'tel' ),
				'partner_type' => array( 'label' => __( 'I am a', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Builder', 'Contractor', 'Real estate professional', 'Landowner', 'Other' ) ),
				'website'      => array( 'label' => __( 'Website (optional)', 'feran-waju' ), 'type' => 'url', 'autocomplete' => 'url' ),
				'message'      => array( 'label' => __( 'Tell us about your business and how we might work together', 'feran-waju' ), 'type' => 'textarea', 'required' => true, 'full' => true ),
			),
		),
		'contractor' => array(
			'label'  => __( 'Contractor Application', 'feran-waju' ),
			'submit' => __( 'Submit Application', 'feran-waju' ),
			'success_title' => __( 'Thank you — your application has been received.', 'feran-waju' ),
			'success_text'  => __( 'We will review your details and reach out when a project matches your trade and service area. Submitting an application does not guarantee work.', 'feran-waju' ),
			'fields' => array(
				'h_company'    => array( 'label' => __( 'Company', 'feran-waju' ), 'type' => 'heading' ),
				'name'         => array( 'label' => __( 'Contact name', 'feran-waju' ), 'type' => 'text', 'required' => true, 'autocomplete' => 'name' ),
				'company'      => array( 'label' => __( 'Company name', 'feran-waju' ), 'type' => 'text', 'required' => true, 'autocomplete' => 'organization' ),
				'email'        => array( 'label' => __( 'Email', 'feran-waju' ), 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ),
				'phone'        => array( 'label' => __( 'Phone', 'feran-waju' ), 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ),
				'business_address' => array( 'label' => __( 'Business address', 'feran-waju' ), 'type' => 'text', 'required' => true, 'full' => true, 'autocomplete' => 'street-address' ),
				'structure'    => array( 'label' => __( 'Business structure', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Sole proprietor', 'LLC', 'Corporation', 'Partnership', 'Other' ) ),
				'experience'   => array( 'label' => __( 'Years in business', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Less than 2 years', '2–5 years', '5–10 years', '10+ years' ) ),
				'website'      => array( 'label' => __( 'Website or portfolio (optional)', 'feran-waju' ), 'type' => 'url', 'autocomplete' => 'url', 'full' => true ),
				'h_trade'      => array( 'label' => __( 'Trade & capacity', 'feran-waju' ), 'type' => 'heading' ),
				'trade'        => array( 'label' => __( 'Primary trade', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'General contractor', 'Framing / carpentry', 'Concrete / foundation', 'Roofing', 'Electrical', 'Plumbing', 'HVAC', 'Drywall / painting', 'Flooring / tile', 'Cabinetry / millwork', 'Landscaping / site work', 'Demolition', 'Accessibility modifications', 'Janitorial / commercial cleaning', 'Facility maintenance', 'Pressure washing / exterior cleaning', 'Other' ) ),
				'other_trades' => array( 'label' => __( 'Other trades or services (optional)', 'feran-waju' ), 'type' => 'text' ),
				'area'         => array( 'label' => __( 'Service area', 'feran-waju' ), 'type' => 'text', 'required' => true, 'placeholder' => __( 'e.g. Dallas County, Tarrant County', 'feran-waju' ) ),
				'crew_size'    => array( 'label' => __( 'Crew size', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( '1–2', '3–5', '6–15', '16+' ) ),
				'project_size' => array( 'label' => __( 'Typical project size', 'feran-waju' ), 'type' => 'select', 'options' => array( 'Under $25,000', '$25,000–$100,000', '$100,000–$500,000', 'Over $500,000' ) ),
				'public_work'  => array( 'label' => __( 'Government or public-sector experience?', 'feran-waju' ), 'type' => 'select', 'options' => array( 'Yes — as a prime contractor', 'Yes — as a subcontractor', 'No' ) ),
				'h_quals'      => array( 'label' => __( 'Licensing, insurance & compliance', 'feran-waju' ), 'type' => 'heading' ),
				'license'      => array( 'label' => __( 'Trade license type and number', 'feran-waju' ), 'type' => 'text', 'full' => true, 'placeholder' => __( 'e.g. TDLR electrical contractor #…, or "Not required for my trade"', 'feran-waju' ) ),
				'liability'    => array( 'label' => __( 'General liability insurance', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Yes — $1M+ per occurrence', 'Yes — under $1M per occurrence', 'No' ) ),
				'workers_comp' => array( 'label' => __( 'Workers’ compensation', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Yes', 'No / exempt' ) ),
				'bonding'      => array( 'label' => __( 'Bonding', 'feran-waju' ), 'type' => 'select', 'options' => array( 'Bonded', 'Can obtain bonding', 'Not bonded' ) ),
				'documents'    => array( 'label' => __( 'Can you provide a W-9 and certificate of insurance on request?', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'Yes', 'No' ) ),
				'registrations' => array( 'label' => __( 'Registrations & certifications (optional)', 'feran-waju' ), 'type' => 'text', 'full' => true, 'placeholder' => __( 'e.g. SAM.gov UEI, Texas HUB, MBE/WBE, OSHA 10/30, EPA RRP lead-safe', 'feran-waju' ) ),
				'h_refs'       => array( 'label' => __( 'References & experience', 'feran-waju' ), 'type' => 'heading' ),
				'references'   => array( 'label' => __( 'Two or three recent references', 'feran-waju' ), 'type' => 'textarea', 'required' => true, 'full' => true, 'placeholder' => __( 'Name, company, phone or email, and the project you completed for them.', 'feran-waju' ) ),
				'message'      => array( 'label' => __( 'Tell us about your work', 'feran-waju' ), 'type' => 'textarea', 'required' => true, 'full' => true, 'placeholder' => __( 'Recent projects, specialties, safety record and availability.', 'feran-waju' ) ),
			),
		),
		'contact' => array(
			'label'  => __( 'Contact', 'feran-waju' ),
			'submit' => __( 'Send Message', 'feran-waju' ),
			'success_title' => __( 'Thank you — your message has been sent.', 'feran-waju' ),
			'success_text'  => __( 'We will respond as soon as possible.', 'feran-waju' ),
			'fields' => array(
				'name'    => array( 'label' => __( 'Full name', 'feran-waju' ), 'type' => 'text', 'required' => true, 'autocomplete' => 'name' ),
				'email'   => array( 'label' => __( 'Email', 'feran-waju' ), 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ),
				'phone'   => array( 'label' => __( 'Phone', 'feran-waju' ), 'type' => 'tel', 'autocomplete' => 'tel' ),
				'organization' => array( 'label' => __( 'Organization / agency (optional)', 'feran-waju' ), 'type' => 'text', 'autocomplete' => 'organization' ),
				'subject' => array( 'label' => __( 'Subject', 'feran-waju' ), 'type' => 'select', 'required' => true, 'options' => array( 'General inquiry', FW_GOV_SUBJECT, 'Selling a property', 'Partnership', 'Other' ) ),
				'message' => array( 'label' => __( 'Message', 'feran-waju' ), 'type' => 'textarea', 'required' => true, 'full' => true ),
			),
		),
	);
}

/**
 * A form's input fields, without its section headings.
 */
function fw_input_fields( $form ) {
	return array_filter(
		$form['fields'],
		function ( $field ) {
			return 'heading' !== $field['type'];
		}
	);
}

/**
 * Spam signals in submitted values: links in name fields or a message stuffed with links.
 */
function fw_looks_like_spam( $values ) {
	foreach ( array( 'name', 'company', 'organization' ) as $key ) {
		if ( ! empty( $values[ $key ] ) && preg_match( '#https?://|www\.#i', $values[ $key ] ) ) {
			return true;
		}
	}
	$links = 0;
	foreach ( array( 'message', 'references' ) as $key ) {
		if ( ! empty( $values[ $key ] ) ) {
			$links += preg_match_all( '#https?://#i', $values[ $key ] );
		}
	}
	return $links > 3;
}

/**
 * Per-visitor submission limit: at most 5 submissions in 10 minutes from one IP address.
 */
function fw_rate_limited() {
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key  = 'fw_rate_' . md5( $ip );
	$hits = (int) get_transient( $key );
	if ( $hits >= 5 ) {
		return true;
	}
	set_transient( $key, $hits + 1, 10 * MINUTE_IN_SECONDS );
	return false;
}

/**
 * Error/old-input state carried across the redirect.
 */
function fw_form_state( $type ) {
	$state = array( 'status' => '', 'errors' => array(), 'values' => array() );
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display-only state.
	if ( ! isset( $_GET['fw_form'] ) || sanitize_key( $_GET['fw_form'] ) !== $type ) {
		return $state;
	}
	$state['status'] = isset( $_GET['fw_status'] ) ? sanitize_key( $_GET['fw_status'] ) : '';
	if ( 'error' === $state['status'] && isset( $_GET['fw_token'] ) ) {
		$stored = get_transient( 'fw_form_' . sanitize_key( $_GET['fw_token'] ) );
		if ( is_array( $stored ) ) {
			$state = array_merge( $state, $stored );
		}
	}
	// phpcs:enable
	return $state;
}

function fw_render_form( $type ) {
	$forms = fw_forms();
	if ( ! isset( $forms[ $type ] ) ) {
		return;
	}
	$form  = $forms[ $type ];
	$state = fw_form_state( $type );
	$id    = 'fw-form-' . $type;

	echo '<div class="form-card" id="' . esc_attr( $id ) . '">';

	if ( 'success' === $state['status'] ) {
		?>
		<div class="form-success" role="status" tabindex="-1">
			<?php echo fw_icon( 'check', 'form-success__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<h3 class="form-success__title"><?php echo esc_html( $form['success_title'] ); ?></h3>
			<p><?php echo esc_html( $form['success_text'] ); ?></p>
			<a class="text-link" href="<?php echo esc_url( get_permalink() . '#' . $id ); ?>"><?php esc_html_e( 'Submit another response', 'feran-waju' ); ?></a>
		</div>
		</div>
		<?php
		return;
	}

	$errors = $state['errors'];
	$values = $state['values'];

	if ( $errors ) {
		$message = isset( $errors['_form'] ) ? $errors['_form'] : __( 'Please review the highlighted fields and try again.', 'feran-waju' );
		echo '<div class="form-alert" role="alert">' . esc_html( $message ) . '</div>';
	}
	?>
	<form class="fw-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-fw-form>
		<input type="hidden" name="action" value="fw_submit">
		<input type="hidden" name="fw_form" value="<?php echo esc_attr( $type ); ?>">
		<input type="hidden" name="fw_ts" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="fw_redirect" value="<?php echo esc_url( get_permalink() ); ?>">
		<?php wp_nonce_field( 'fw_submit_' . $type, 'fw_nonce' ); ?>
		<div class="fw-form__hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $id ); ?>-hp">Leave this field empty</label>
			<input type="text" id="<?php echo esc_attr( $id ); ?>-hp" name="fw_hp" tabindex="-1" autocomplete="off">
		</div>

		<div class="fw-form__grid">
			<?php
			foreach ( $form['fields'] as $key => $field ) :
				if ( 'heading' === $field['type'] ) {
					printf( '<h3 class="fw-form__section">%s</h3>', esc_html( $field['label'] ) );
					continue;
				}
				$field_id  = $id . '-' . $key;
				$value     = isset( $values[ $key ] ) ? $values[ $key ] : '';
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- preselects an option only.
				if ( ! $values && 'select' === $field['type'] && isset( $_GET[ $key ] ) && in_array( wp_unslash( $_GET[ $key ] ), $field['options'], true ) ) {
					$value = wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- whitelisted above.
				}
				$has_error = isset( $errors[ $key ] );
				$required  = ! empty( $field['required'] );
				$attrs     = $required ? ' required aria-required="true"' : '';
				if ( ! empty( $field['autocomplete'] ) ) {
					$attrs .= ' autocomplete="' . esc_attr( $field['autocomplete'] ) . '"';
				}
				if ( ! empty( $field['inputmode'] ) ) {
					$attrs .= ' inputmode="' . esc_attr( $field['inputmode'] ) . '"';
				}
				if ( ! empty( $field['placeholder'] ) ) {
					$attrs .= ' placeholder="' . esc_attr( $field['placeholder'] ) . '"';
				}
				if ( $has_error ) {
					$attrs .= ' aria-invalid="true" aria-describedby="' . esc_attr( $field_id ) . '-error"';
				}
				$classes = 'field field--' . $field['type'] . ( ! empty( $field['full'] ) ? ' field--full' : '' ) . ( $has_error ? ' has-error' : '' );
				?>
				<div class="<?php echo esc_attr( $classes ); ?>">
					<label class="field__label" for="<?php echo esc_attr( $field_id ); ?>">
						<?php echo esc_html( $field['label'] ); ?>
						<?php if ( $required ) : ?><span class="field__req" aria-hidden="true">*</span><?php endif; ?>
					</label>
					<?php if ( 'textarea' === $field['type'] ) : ?>
						<textarea id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="5"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>><?php echo esc_textarea( $value ); ?></textarea>
					<?php elseif ( 'select' === $field['type'] ) : ?>
						<select id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<option value=""><?php esc_html_e( 'Select…', 'feran-waju' ); ?></option>
							<?php foreach ( $field['options'] as $option ) : ?>
								<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $value, $option ); ?>><?php echo esc_html( $option ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php else : ?>
						<input type="<?php echo esc_attr( $field['type'] ); ?>" id="<?php echo esc_attr( $field_id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>"<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php endif; ?>
					<?php if ( $has_error ) : ?>
						<p class="field__error" id="<?php echo esc_attr( $field_id ); ?>-error"><?php echo esc_html( $errors[ $key ] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<div class="field field--full field--consent<?php echo isset( $errors['consent'] ) ? ' has-error' : ''; ?>">
				<label class="checkbox" for="<?php echo esc_attr( $id ); ?>-consent">
					<input type="checkbox" id="<?php echo esc_attr( $id ); ?>-consent" name="consent" value="1" required <?php checked( ! empty( $values['consent'] ) ); ?>>
					<span class="checkbox__box" aria-hidden="true"></span>
					<span class="checkbox__text">
						<?php echo esc_html( fw_opt( 'consent_text' ) ); ?>
						<?php
						printf(
							/* translators: %s: privacy policy link */
							esc_html__( 'See our %s.', 'feran-waju' ),
							'<a href="' . esc_url( fw_page_url( 'privacy-policy' ) ) . '">' . esc_html__( 'Privacy Policy', 'feran-waju' ) . '</a>'
						);
						?>
					</span>
				</label>
				<?php if ( isset( $errors['consent'] ) ) : ?>
					<p class="field__error"><?php echo esc_html( $errors['consent'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="fw-form__footer">
			<button type="submit" class="btn btn--gold" data-label-sending="<?php esc_attr_e( 'Sending…', 'feran-waju' ); ?>">
				<span><?php echo esc_html( $form['submit'] ); ?></span><?php echo fw_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<p class="fw-form__note"><span aria-hidden="true">*</span> <?php esc_html_e( 'Required fields', 'feran-waju' ); ?></p>
		</div>
	</form>
	</div>
	<?php
}

function fw_handle_submit() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified below per form type.
	$forms    = fw_forms();
	$type     = isset( $_POST['fw_form'] ) ? sanitize_key( $_POST['fw_form'] ) : '';
	$redirect = isset( $_POST['fw_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['fw_redirect'] ) ) : '';
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );

	if ( ! isset( $forms[ $type ] ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$anchor  = '#fw-form-' . $type;
	$success = add_query_arg( array( 'fw_form' => $type, 'fw_status' => 'success' ), $redirect ) . $anchor;

	// Bots: filled honeypot or submitted implausibly fast. Pretend it worked.
	$elapsed = time() - ( isset( $_POST['fw_ts'] ) ? absint( $_POST['fw_ts'] ) : 0 );
	if ( ! empty( $_POST['fw_hp'] ) || $elapsed < 3 ) {
		wp_safe_redirect( $success );
		exit;
	}

	$values = array();
	$errors = array();

	$nonce = isset( $_POST['fw_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fw_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'fw_submit_' . $type ) ) {
		$errors['_form'] = __( 'Your session expired. Please submit the form again.', 'feran-waju' );
	}

	foreach ( fw_input_fields( $forms[ $type ] ) as $key => $field ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by type below.
		$raw = is_string( $raw ) ? $raw : '';

		switch ( $field['type'] ) {
			case 'email':
				$value = sanitize_email( $raw );
				if ( $raw && ! is_email( $value ) ) {
					$errors[ $key ] = __( 'Please enter a valid email address.', 'feran-waju' );
				}
				break;
			case 'url':
				$value = esc_url_raw( trim( $raw ) );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			case 'select':
				$value = in_array( $raw, $field['options'], true ) ? $raw : '';
				break;
			default:
				$value = sanitize_text_field( $raw );
		}

		$value          = mb_substr( $value, 0, 'textarea' === $field['type'] ? 5000 : 300 );
		$values[ $key ] = $value;

		if ( ! empty( $field['required'] ) && '' === $value && ! isset( $errors[ $key ] ) ) {
			$errors[ $key ] = __( 'This field is required.', 'feran-waju' );
		}
	}

	$values['consent'] = empty( $_POST['consent'] ) ? '' : '1';
	if ( ! $values['consent'] ) {
		$errors['consent'] = __( 'Please confirm your consent so we can respond.', 'feran-waju' );
	}
	// phpcs:enable

	if ( ! $errors && fw_looks_like_spam( $values ) ) {
		wp_safe_redirect( $success );
		exit;
	}
	if ( ! $errors && fw_rate_limited() ) {
		$errors['_form'] = __( 'We have received several submissions from you in a short time. Please wait a few minutes and try again, or email us directly.', 'feran-waju' );
	}

	if ( $errors ) {
		$token = strtolower( wp_generate_password( 16, false ) );
		set_transient( 'fw_form_' . $token, array( 'errors' => $errors, 'values' => $values ), 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( array( 'fw_form' => $type, 'fw_status' => 'error', 'fw_token' => $token ), $redirect ) . $anchor );
		exit;
	}

	fw_store_submission( $type, $values );
	wp_safe_redirect( $success );
	exit;
}
add_action( 'admin_post_fw_submit', 'fw_handle_submit' );
add_action( 'admin_post_nopriv_fw_submit', 'fw_handle_submit' );

function fw_store_submission( $type, $values ) {
	$form     = fw_forms()[ $type ];
	$labelled = array();
	foreach ( fw_input_fields( $form ) as $key => $field ) {
		if ( '' !== $values[ $key ] ) {
			$labelled[ $field['label'] ] = $values[ $key ];
		}
	}
	$labelled[ __( 'Consent', 'feran-waju' ) ] = fw_opt( 'consent_text' );

	$title = $form['label'] . ' — ' . $values['name'];
	if ( 'sell' === $type ) {
		$title .= ' — ' . $values['property_type'] . ', ' . $values['address'] . ', ' . $values['city'];
	} elseif ( 'contractor' === $type ) {
		$title .= ' — ' . $values['company'] . ' (' . $values['trade'] . ')';
	} elseif ( 'contact' === $type && FW_GOV_SUBJECT === $values['subject'] ) {
		$title = __( 'Government Inquiry', 'feran-waju' ) . ' — ' . $values['name'] . ( $values['organization'] ? ', ' . $values['organization'] : '' );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'fw_submission',
			'post_status' => 'private',
			'post_title'  => $title,
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, 'fw_type', $type );
		update_post_meta( $post_id, 'fw_email', $values['email'] );
		update_post_meta( $post_id, 'fw_fields', $labelled );
	} else {
		$post_id = 0;
	}

	$mail = fw_send_submission_email( $type, $values, $title, $labelled, $post_id );
	if ( $post_id ) {
		update_post_meta( $post_id, 'fw_mail', $mail );
	}
}

/**
 * Email the team about a submission. Returns the fw_mail_send() result.
 */
function fw_send_submission_email( $type, $values, $title, $labelled, $post_id = 0 ) {
	$form = fw_forms()[ $type ];
	$to   = fw_opt( 'notify_email' ) ? fw_opt( 'notify_email' ) : fw_opt( 'email' );
	// Government inquiries go to the business email when one is set.
	if ( 'contact' === $type && FW_GOV_SUBJECT === $values['subject'] && fw_opt( 'gov_email' ) ) {
		$to = fw_opt( 'gov_email' );
	}
	$to            = apply_filters( 'fw_submission_email_to', $to, $type, $values );
	$dashboard_url = $post_id ? admin_url( 'post.php?post=' . $post_id . '&action=edit' ) : '';
	$is_gov        = 'contact' === $type && FW_GOV_SUBJECT === $values['subject'];

	$text = '';
	foreach ( $labelled as $label => $value ) {
		$text .= $label . ":\n" . $value . "\n\n";
	}
	if ( $dashboard_url ) {
		$text .= __( 'View in dashboard:', 'feran-waju' ) . ' ' . $dashboard_url . "\n";
	}

	// Name, email and phone head the email's contact card, so they are left out of the detail rows.
	$rows = array();
	foreach ( fw_input_fields( $form ) as $key => $field ) {
		if ( '' !== $values[ $key ] && ! in_array( $key, array( 'name', 'email', 'phone' ), true ) ) {
			$rows[] = array( 'label' => $field['label'], 'value' => $values[ $key ], 'type' => $field['type'] );
		}
	}
	ob_start();
	get_template_part(
		'template-parts/email-submission',
		null,
		array(
			'form_label'    => $form['label'],
			/* translators: %s: form name, e.g. Contractor Application */
			'heading'       => $is_gov ? __( 'New Government Inquiry', 'feran-waju' ) : sprintf( __( 'New %s', 'feran-waju' ), 'contact' === $type ? __( 'Message', 'feran-waju' ) : $form['label'] ),
			'rows'          => $rows,
			'consent'       => fw_opt( 'consent_text' ),
			'name'          => $values['name'],
			'email'         => $values['email'],
			'phone'         => isset( $values['phone'] ) ? $values['phone'] : '',
			'dashboard_url' => $dashboard_url,
			'badge'         => $is_gov ? __( 'Government / Agency', 'feran-waju' ) : '',
			'submitted'     => wp_date( 'l, F j, Y \\a\\t g:i a' ),
		)
	);
	$html = ob_get_clean();

	// Plain-text copy for email apps that don't display HTML.
	$alt_body = function ( $phpmailer ) use ( $text ) {
		$phpmailer->AltBody = $text; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	};
	add_action( 'phpmailer_init', $alt_body );

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'Reply-To: ' . str_replace( array( '"', '<', '>', ',' ), '', $values['name'] ) . ' <' . $values['email'] . '>',
	);
	/* translators: 1: form name, 2: submission title */
	$subject = sprintf( __( '[FERAN & WAJU] New %1$s submission: %2$s', 'feran-waju' ), $form['label'], $title );
	$mail    = fw_mail_send( $to, $subject, $html, $headers );
	// A freemail Reply-To counts against the email in spam filters. If the server refuses it as
	// spam, send it again without one: the visitor's address is in the email either way.
	if ( ! $mail['sent'] && false !== stripos( $mail['error'], 'spam' ) ) {
		$first = $mail['error'];
		$mail  = fw_mail_send( $to, $subject, $html, array( $headers[0] ) );
		/* translators: %s: the first attempt's error */
		$mail['error'] = trim( $mail['error'] . ' ' . sprintf( __( '(First attempt with Reply-To was refused: %s)', 'feran-waju' ), $first ) );
	}
	remove_action( 'phpmailer_init', $alt_body );
	return $mail;
}
