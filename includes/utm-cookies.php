<?php


class Utm_Catcher
{

    /**
     * The cookie expriation time in seconds.
     * @var     string
     * @access  public
     * @since   1.0.0
     */
    public $cookie_expires;

    /**
     * Constructor function.
     * @access  public
     * @return  void
     * @since   1.0.0
     */
    public function __construct()
    {
        // Sets 30 days expiration on all cookies
        $this->cookie_expires = 86400 * 30;

        add_action('send_headers', [ $this, 'catchit' ]);
    }

    /**
     * Catches URL parameters, filters our UTM values, and sets cookies
     *
     * @access  public
     * @since   1.0.0
     * @return  void
     */
    public function catchit() {

        if ( !isset($_GET['ndl']) && isset($_GET['utm_source']) && empty($_COOKIE['target_url_write'])) {

            $domain = parse_url(get_site_url());
            $target_url = $domain['scheme'].'://'.$domain['host'].'/?'.$_SERVER['QUERY_STRING'];

            setrawcookie('affiliate', $target_url, strtotime("+{$this->cookie_expires} seconds"), '/');

            setrawcookie('target_date', date('c'), strtotime("+{$this->cookie_expires} seconds"), '/');

            setrawcookie('target_url_write', '1', strtotime("+60 seconds"), '/');
        }

    }

}

new Utm_Catcher();

