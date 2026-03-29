<?php
if( !defined('ABSPATH') ) exit;

if( !class_exists('SS_Form') ):

    class SS_Form {

        public const NAME = 1;

        public const EMAIL = 2;

        public const MESSAGE = 3;

        public const COMPANY = 4;
        public const REASON_FOR_CONTACT = 5;

        public const SMS_COMPLIANT = 6;

        public const PHONE = 7;

        function __construct() {
            add_action( 'wpforms_process_complete', [$this, 'save_contact'], 10, 4 );
        }

        public function save_contact( $fields, $entry, $form_data, $entry_id ): void
        {
            $post = wp_insert_post([
                'post_type' => 'contact',
                'post_status' => 'publish',
                'post_title' => $fields[self::NAME]['value'],
                'post_content' => $fields[self::MESSAGE]['value'],
            ]);

            if( is_wp_error( $post ) ) {
                wpforms()->process->errors[ $form_data['id'] ] = esc_html__( $post->get_error_message() );
                error_log( $post->get_error_message() . ":" . $entry_id );
                return;
            }

            update_post_meta( $post, 'contact_first_name', $fields[self::NAME]['first'] );
            update_post_meta( $post, 'contact_last_name', $fields[self::NAME]['last'] );
            update_post_meta( $post, 'contact_email', $fields[self::EMAIL]['value'] );
            update_post_meta( $post, 'contact_phone', $fields[self::PHONE]['value'] );
            update_post_meta( $post, 'contact_sms_compliant', $fields[self::SMS_COMPLIANT]['value'] );
            update_post_meta( $post, 'contact_company', $fields[self::COMPANY]['value'] );
            update_post_meta( $post, 'contact_reason', $fields[self::REASON_FOR_CONTACT]['value'] );


            $this->send_sms();
        }

        public function send_sms()
        {

        }
    }

    new SS_Form();

endif;