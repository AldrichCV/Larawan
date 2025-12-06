<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PackageSeeder extends CI_Model
{
    public function run()
    {
        $descriptions = array(
            'Photo Coverage Only',
            'Photo Coverage Only w/ Prints and Flashdrive',
            'Photo Coverage, Drone Photo Only With Prints & Flashdrive',
            'Video Coverage Only',
            'Video Coverage Only With Flashdrive',
            'Video Coverage Only, Drone Video With Flashdrive',
            'Photo Coverage & Video Coverage Only',
            'Photo Coverage, Video Coverage With Prints & Flashdrive',
            'Photo Coverage, Video Coverage, Drone Photo, Drone Video',
        );

        $pc_count = 1;
        $vc_count = 1;
        $mx_count = 1;
        $data = array();

        foreach ($descriptions as $desc) {
            // ✅ Determine package type
            if (stripos($desc, 'Video') !== false && stripos($desc, 'Photo') === false) {
                // ✅ Pure Video
                $code = 'VC' . $vc_count++;
            } elseif (stripos($desc, 'Photo') !== false && stripos($desc, 'Video') === false) {
                // ✅ Pure Photo
                $code = 'PC' . $pc_count++;
            } else {
                // ✅ Mixed Photo + Video
                $code = 'MX' . $mx_count++;
            }

            $data[] = array(
                'package_code' => $code,
                'description' => $desc,
            );
        }

        $this->db->truncate('packages');

        $this->db->insert_batch('packages', $data);

        echo "Packages seeded successfully!\n";
    }
}
