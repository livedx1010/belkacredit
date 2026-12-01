<?php
/* Function for checkout user loans */
function user_loans() {
	if ( isset($_COOKIE['auth_token']) && isset($_COOKIE['user_id']) ) {
      $api_url_users = 'https://'.API_PATH.'/api/users/';

	$url = $api_url_users.$_COOKIE['user_id'];
	$args = array(
		'method' => 'GET',
		'httpversion' => '1.0',
		'headers'     => array(
								'X-AUTH-TOKEN' => $_COOKIE['auth_token']."\r\n"));

		$response_loans = wp_remote_post($url.'/loans', $args);
		$user_loans = json_decode(wp_remote_retrieve_body( $response_loans ));
		$loans_states = [ 'active', 'defaulted', 'pending' ];
		$end_loan = end($user_loans);

		if ( !empty($user_loans) && in_array($end_loan->state, $loans_states) ) {
			return true;
		} else {
			$response_applications = wp_remote_post($url.'/applications', $args);
			$user_applications = json_decode(wp_remote_retrieve_body( $response_applications ));
			$applications_states = [ 'pending', 'processing', 'approved' ];
			$end_application = end($user_applications);

			if ( !empty($user_loans) && in_array($end_application->state, $applications_states) ) {
				return true;
			}
		}
	}

	return false;
}

function get_user_name() {
   $api_url_users = 'https://'.API_PATH.'/api/users/';
	$url = $api_url_users.$_COOKIE['user_id'];
	$args = array(
		'method'      => 'GET',
		'httpversion' => '1.0',
		'headers'     => array(
							'X-AUTH-TOKEN' => $_COOKIE['auth_token']."\r\n"));

	$response = wp_remote_post($url, $args);
	$user_data = json_decode(wp_remote_retrieve_body( $response ));

	if($user_data) {
		return $user_data->first_name;
	}

	return false;
}

function has_loan() {
	if( user_loans() )
		setcookie('has_loans', '1', time() + 3600, '/');
	else
		setcookie('has_loans', '');
}
