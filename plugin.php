<?php
/*
Name: Font Awesome Kit Script
Author: SeanChDavis
Description: Embed the script tag for your preferred Font Awesome "Kit" into the document head.
Version: 0.1
Requires: 0.1
Class: SCHD_Font_Awesome_Kit_Script
Docs:
License: MIT
License URI: https://opensource.org/licenses/mit
Copyright (c) 2025 SeanChDavis
*/

class SCHD_Font_Awesome_Kit_Script extends PM_Plugin {
    public $title = 'Font Awesome Kit Script';
    public $type = 'box';
    public $head = true;
    public $custodians = array(
        'HTML_Head' => array(
            'order' => 10,
            'startup' => true
        )
    );

    /**
     * Returns the site options for Font Awesome Kit Script.
     *
     * @return array The site options array with a field for the kit ID.
     */
    public function site_options() {

        return array(
            'kit_id' => array(
                'type' => 'text',
                'width' => 'medium',
                'label' => 'Kit ID',
                'tooltip' => 'Enter the unique ID of your Font Awesome Kit. You can find this ID in your Font Awesome account under the Kits section. It is part of the script URL, typically formatted as <code>https://kit.fontawesome.com/<span style="color: #ffdf38">01235abcde</span>.js</code>. Enter only the ID part, without the full URL.',
            ),
            'kit_id_desc' => array(
                'type' => 'custom',
                'label' => 'Embedding Your Script Tag',
                'html' => '<p style="max-width:768px; margin-bottom:1rem">Entering and saving your Kit ID here will build the script tag. To embed it into your document head, <a href="../theme/editor">visit the PageMotor Theme Editor</a> and add it to the HTML Head container in the templates where you intend to use Font Awesome.</p>',
            ),
            'kit_optimize' => array(
                'type' => 'custom',
                'label' => 'Script Optimization',
                'html' => '<p style="max-width:768px">Consider adjusting your Font Awesome Kit settings to optimize performance. You can choose to load only the icons you need, which can significantly reduce the size of the script and improve page load times. <a href="https://fontawesome.com/kits/">Visit your Kits page to adjust your Kit settings.</p>',
            ),
        );
    }

    /**
     * Outputs the final script tag to be used in the document <head>.
     *
     * @param int $depth The depth of the HTML output.
     */
    public function html($depth = 0) {
        $kit_ID = !empty($this->site_options['kit_id']) ? $this->site_options['kit_id'] : false;
        if (!empty($kit_ID)) {
            echo "<script src=\"https://kit.fontawesome.com/" . $kit_ID . ".js\" crossorigin=\"anonymous\"></script>\n";
        }
    }
}