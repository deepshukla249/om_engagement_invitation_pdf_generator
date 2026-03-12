<?php
defined('BASEPATH') or exit('No direct script access allowed');

use setasign\Fpdi\Tcpdf\Fpdi;


require_once FCPATH . 'vendor/autoload.php';

class Invitation extends CI_Controller
{


    public function generate($inviter = "om")
    {

        require_once APPPATH . '../vendor/autoload.php';

        if ($inviter == "dhvani") {
            $csvFile = FCPATH . 'uploads/invitees_dhvani.csv';
            $template = FCPATH . 'uploads/file_template/dhvani_invitation_template';
        } else {
            $csvFile = FCPATH . 'uploads/invitees_om.csv';
            $template = FCPATH . 'uploads/file_template/om_invitation_template.pdf';
        }


        $handle = fopen($csvFile, "r");

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

            $name = trim($data[0]);
            // $name = "સંજયભાઈ શુક્લ";
            // $name = "દીપ શુકલ";

            $pdf = new Fpdi();

            $pageCount = $pdf->setSourceFile($template);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);

                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);

                $pdf->useTemplate($templateId);

                // Add name only on page 1
                if ($pageNo == 2) {

                    // $pdf->SetFont('Helvetica', 'B', 10);
                    $pdf->SetFont('notosansgujarati', '', 10);
                    // $pdf->SetFont('notoserifgujarati', '', 10);
                    // $pdf->SetFont('NotoSansGujarati-Regular.ttf', '', 10);

                    $pdf->SetTextColor(244, 67, 54);

                    $pdf->SetXY(8, 40);
                    $pdf->Cell(0, 10, $name, 0, 0, 'C');
                }
            }


            $dir = FCPATH . 'uploads/invitations/' . $inviter . "/";

            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $fileName = $dir . $name . '.pdf';
            $pdf->Output($fileName, 'F');
        }

        fclose($handle);

        echo "Invitations Generated Successfully for " . $inviter;
    }

    public function generatev1($inviter = "om")
    {

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'fontDir' => [
                FCPATH . 'vendor/mpdf/mpdf/ttfonts',
                APPPATH . 'fonts'
            ],
            'fontdata' => [
                'gujarati' => [
                    'R' => 'NotoSansGujarati-Regular.ttf'
                ]
            ],
            'default_font' => 'gujarati'
        ]);

        $guest_name = "દીપ શુકલ";

        $html = '
        <html>
        <body style="font-family: gujarati; text-align:center; margin-top:200px;">
            <div style="font-size:40px;">
                ' . $guest_name . '
            </div>
        </body>
        </html>
        ';

        $mpdf->WriteHTML($html);

        $mpdf->Output('invitation.pdf', 'I');
    }


    public function generatev2($inviter = "om")
    {
        require_once APPPATH . '../vendor/autoload.php';

        $file_type = "json"; // csv or json

        if ($inviter == "dhvani") {

            $csvFile = FCPATH . 'uploads/invitees_dhvani.csv';
            $jsonFile = FCPATH . 'uploads/invitees_dhvani.json';
            $template = FCPATH . 'uploads/file_template/dhvani_invitation_template.pdf';
        } else {

            $csvFile = FCPATH . 'uploads/invitees_om.csv';
            $jsonFile = FCPATH . 'uploads/invitees_om.json';
            $template = FCPATH . 'uploads/file_template/om_invitation_template.pdf';
        }

        $guest_list = [];

        // -------- LOAD GUEST LIST --------
        if ($file_type == "csv") {

            $handle = fopen($csvFile, "r");

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

                $guest_list[] = trim($data[0]);
            }

            fclose($handle);
        } else if ($file_type == "json") {

            $json = file_get_contents($jsonFile);
            $data = json_decode($json, true);

            foreach ($data as $row) {

                $guest_list[] = trim($row['name']);
            }
        }

        // -------- GENERATE INVITATIONS --------
        foreach ($guest_list as $name) {

            $pdf = new Fpdi();

            $pageCount = $pdf->setSourceFile($template);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);

                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);

                $pdf->useTemplate($templateId);

                // Add name on page 2
                if ($pageNo == 2) {

                    $pdf->SetFont('notosansgujarati', 'B', 10);
                    $pdf->SetTextColor(244, 67, 54);

                    $pdf->SetXY(0, 40);
                    $pdf->Cell(0, 10, $name, 0, 0, 'C');
                }
            }

            $dir = FCPATH . 'uploads/invitations/' . $inviter . "/";

            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $safeName = preg_replace('/[^a-zA-Z0-9_\x{0A80}-\x{0AFF}]/u', '-', $name);
            $fileName = $dir  . 'Om & Dhvani Engagement Invitation ' . $safeName . '.pdf';

            $pdf->Output($fileName, 'F');
        }

        echo "Invitations Generated Successfully for " . $inviter;
    }

    public function generatev3($inviter = "om")
    {
        // dd($inviter);
        require_once APPPATH . '../vendor/autoload.php';

        $file_type = "json"; // csv or json

        if ($inviter == "dhvani") {

            $csvFile = FCPATH . 'uploads/invitees_dhvani.csv';
            $jsonFile = FCPATH . 'uploads/invitees_dhvani.json';
            $template = FCPATH . 'uploads/file_template/dhvani_invitation_template.pdf';
        } else {

            $csvFile = FCPATH . 'uploads/invitees_om.csv';
            $jsonFile = FCPATH . 'uploads/invitees_om.json';
            $template = FCPATH . 'uploads/file_template/om_invitation_template.pdf';
        }

        $guest_list = [];

        // -------- LOAD GUEST LIST --------
        if ($file_type == "csv") {

            $handle = fopen($csvFile, "r");

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

                $name = trim($data[0]);
                if ($name != "") {
                    $guest_list[] = $name;
                }
            }

            fclose($handle);
        } else if ($file_type == "json") {

            $json = file_get_contents($jsonFile);
            $data = json_decode($json, true);

            foreach ($data as $row) {

                $name = trim($row['name']);
                if ($name != "") {
                    $guest_list[] = $name;
                }
            }
        }

        // -------- PREPARE URL EXPORT FILES --------
        $csvExport = FCPATH . 'uploads/guest_links_' . $inviter . '.csv';
        $jsonExport = FCPATH . 'uploads/guest_links_' . $inviter . '.json';

        $csvHandle = fopen($csvExport, 'w');
        fputcsv($csvHandle, ['name', 'url']);

        $jsonData = [];

        // -------- GENERATE INVITATIONS --------
        foreach ($guest_list as $name) {

            $pdf = new Fpdi();

            $pageCount = $pdf->setSourceFile($template);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);

                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);

                $pdf->useTemplate($templateId);

                // Add name on page 2
                if ($pageNo == 2) {

                    $pdf->SetFont('notosansgujarati', 'B', 10);
                    $pdf->SetTextColor(244, 67, 54);

                    $pdf->SetXY(0, 40);
                    $pdf->Cell(0, 10, $name, 0, 0, 'C');
                }
            }

            // -------- GENERATE WEBSITE LINK --------
            // $link = "https://ominvitation.in?name=" . urlencode($name);
            $link = "https://ominvitation.in?name=" . $name;

            // Save to CSV
            fputcsv($csvHandle, [$name, $link]);

            // Save to JSON
            $jsonData[] = [
                "name" => $name,
                "url" => $link
            ];

            // -------- SAVE PDF --------
            $dir = FCPATH . 'uploads/invitations/' . $inviter . "/";

            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $safeName = preg_replace('/[^a-zA-Z0-9_\x{0A80}-\x{0AFF}]/u', '-', $name);

            $fileName = $dir . 'Om & Dhvani Engagement Invitation ' . $safeName . '.pdf';

            $pdf->Output($fileName, 'F');
        }

        // -------- CLOSE EXPORT FILES --------
        fclose($csvHandle);

        file_put_contents(
            $jsonExport,
            json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        echo "Invitations Generated Successfully for " . $inviter;
    }

    public function generatev4($inviter = "om")
    {
        require_once APPPATH . '../vendor/autoload.php';

        $file_type = "json"; // csv or json

        if ($inviter == "dhvani") {

            $csvFile = FCPATH . 'uploads/invitees_dhvani.csv';
            $jsonFile = FCPATH . 'uploads/invitees_dhvani.json';
            $template = FCPATH . 'uploads/file_template/dhvani_invitation_template.pdf';
        } else {

            $csvFile = FCPATH . 'uploads/invitees_om.csv';
            $jsonFile = FCPATH . 'uploads/invitees_om.json';
            $template = FCPATH . 'uploads/file_template/om_invitation_template.pdf';
        }

        $guest_list = [];

        // -------- LOAD GUEST LIST --------
        if ($file_type == "csv") {

            $handle = fopen($csvFile, "r");

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

                $name = trim($data[0]);
                if ($name != "") {
                    $guest_list[] = $name;
                }
            }

            fclose($handle);
        } else if ($file_type == "json") {

            $json = file_get_contents($jsonFile);
            $data = json_decode($json, true);

            foreach ($data as $row) {

                $name = trim($row['name']);
                if ($name != "") {
                    $guest_list[] = $name;
                }
            }
        }

        // -------- CREATE INVITATION DIRECTORY --------
        $dir = FCPATH . 'uploads/invitations/' . $inviter . "/";

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        // -------- PREPARE URL EXPORT FILES --------
        $csvExport = $dir . 'guest_links_' . $inviter . '.csv';
        $jsonExport = $dir . 'guest_links_' . $inviter . '.json';

        $csvHandle = fopen($csvExport, 'w');
        fputcsv($csvHandle, ['name', 'url']);

        $jsonData = [];

        // -------- GENERATE INVITATIONS --------
        foreach ($guest_list as $name) {

            $pdf = new Fpdi();

            $pageCount = $pdf->setSourceFile($template);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);

                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);

                $pdf->useTemplate($templateId);

                if ($pageNo == 2) {

                    $pdf->SetFont('Helvetica', 'B', 10);

                    // $pdf->SetFont('notosansgujarati', 'B', 10);
                    $pdf->SetTextColor(244, 67, 54);

                    $pdf->SetXY(20, 40);
                    $pdf->Cell(0, 10, $name, 0, 0, 'C');
                }
            }

            // -------- GENERATE WEBSITE LINK --------
            $link = "https://oscreation.in/invitation-om-dhvani?name=" . $name;

            // Save to CSV
            fputcsv($csvHandle, [$name, $link]);

            // Save to JSON
            $jsonData[] = [
                "name" => $name,
                "url" => $link
            ];

            // -------- SAVE PDF --------
            $safeName = preg_replace('/[^a-zA-Z0-9_\x{0A80}-\x{0AFF}]/u', '-', $name);

            $fileName = $dir . 'Om & Dhvani Engagement Invitation ' . $safeName . '.pdf';

            $pdf->Output($fileName, 'F');
        }

        // -------- CLOSE EXPORT FILES --------
        fclose($csvHandle);

        file_put_contents(
            $jsonExport,
            json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        echo "Invitations Generated Successfully for " . $inviter;
    }

    public function preview_names($inviter = "om")
    {
        require_once APPPATH . '../vendor/autoload.php';

        $file_type = "json"; // csv or json

        if ($inviter == "dhvani") {

            $csvFile = FCPATH . 'uploads/invitees_dhvani.csv';
            $jsonFile = FCPATH . 'uploads/invitees_dhvani.json';
        } else {

            $csvFile = FCPATH . 'uploads/invitees_om.csv';
            $jsonFile = FCPATH . 'uploads/invitees_om.json';
        }

        $guest_list = [];

        // Load guests
        if ($file_type == "csv") {

            $handle = fopen($csvFile, "r");

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

                $name = trim($data[0]);
                if ($name != "") {
                    $guest_list[] = $name;
                }
            }

            fclose($handle);
        } else {

            $json = file_get_contents($jsonFile);
            $data = json_decode($json, true);

            foreach ($data as $row) {

                $name = trim($row['name']);
                if ($name != "") {
                    $guest_list[] = $name;
                }
            }
        }

        // Create PDF
        $pdf = new Fpdi();
        $pdf->AddPage();

        $pdf->SetFont('notosansgujarati', '', 12);
        $pdf->SetTextColor(0, 0, 0);

        $y = 20;
        $i = 1;

        foreach ($guest_list as $name) {

            $pdf->SetXY(20, $y);
            $pdf->Cell(0, 8, $i . ". " . $name, 0, 1);

            $y += 8;
            $i++;

            // create new page if needed
            if ($y > 270) {
                $pdf->AddPage();
                $y = 20;
            }
        }

        $pdf->Output("guest_name_preview.pdf", "I");
    }

    public function font_test()
    {
        require_once APPPATH . 'libraries/tfpdf/tfpdf.php';

        $pdf = new tFPDF();
        $pdf->AddPage();

        $pdf->AddFont('shruti', '', 'shruti.ttf', true);
        $pdf->SetFont('shruti', '', 14);

        $pdf->Cell(0, 10, 'ત્રિવેદી');

        $pdf->Output();
    }

    public function generatev5($inviter = "om")
    {
        require_once APPPATH . '../vendor/autoload.php';
        require_once APPPATH . 'libraries/phpqrcode/qrlib.php';

        $file_type = "json"; // csv or json

        if ($inviter == "dhvani") {

            $csvFile = FCPATH . 'uploads/invitees_dhvani.csv';
            $jsonFile = FCPATH . 'uploads/invitees_dhvani.json';
            $template = FCPATH . 'uploads/file_template/dhvani_invitation_template.pdf';
        } else {

            $csvFile = FCPATH . 'uploads/invitees_om.csv';
            $jsonFile = FCPATH . 'uploads/invitees_om.json';
            $template = FCPATH . 'uploads/file_template/om_invitation_template.pdf';
        }

        $guest_list = [];

        // -------- LOAD GUEST LIST --------
        if ($file_type == "csv") {

            $handle = fopen($csvFile, "r");

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

                $name = trim($data[0]);

                if ($name != "") {
                    $guest_list[] = $name;
                }
            }

            fclose($handle);
        } else {

            $json = file_get_contents($jsonFile);
            $data = json_decode($json, true);

            foreach ($data as $row) {

                $name = trim($row['name']);

                if ($name != "") {
                    $guest_list[] = $name;
                }
            }
        }

        // -------- CREATE INVITATION DIRECTORY --------
        $dir = FCPATH . 'uploads/invitations/' . $inviter . "/";

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        // -------- QR DIRECTORY --------
        $qrDir = $dir . 'qr/';

        if (!is_dir($qrDir)) {
            mkdir($qrDir, 0777, true);
        }

        // -------- PREPARE URL EXPORT FILES --------
        $csvExport = $dir . 'guest_links_' . $inviter . '.csv';
        $jsonExport = $dir . 'guest_links_' . $inviter . '.json';

        $csvHandle = fopen($csvExport, 'w');
        fputcsv($csvHandle, ['name', 'url']);

        $jsonData = [];

        // -------- GENERATE INVITATIONS --------
        foreach ($guest_list as $name) {

            $safeName = preg_replace('/[^a-zA-Z0-9_\x{0A80}-\x{0AFF}]/u', '-', $name);

            // -------- GENERATE WEBSITE LINK --------
            $link = "https://oscreation.in/invitation-om-dhvani?name=" . $name;

            // -------- GENERATE QR CODE --------
            $qrFile = $qrDir . $safeName . '.png';
            QRcode::png($link, $qrFile, QR_ECLEVEL_L, 4);

            $pdf = new Fpdi();

            $pageCount = $pdf->setSourceFile($template);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);

                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);

                // -------- ADD NAME --------
                if ($pageNo == 2) {

                    $pdf->SetFont('Helvetica', 'B', 8);
                    $pdf->SetTextColor(244, 67, 54);

                    $pdf->SetXY(20, 40);
                    $pdf->Cell(0, 10, $name, 0, 0, 'C');
                }

                if ($pageNo == 3) {

                    $pdf->SetAutoPageBreak(false);

                    $pageWidth = $size['width'];

                    // venue address
                    $x1 = 15; // box start
                    $y1 = 70; // vertical position 70 fix
                    $w1 = 75; // box width
                    $h1 = 12; // box height

                    // background
                    // $pdf->SetFillColor(255, 240, 245); // soft pink
                    // $pdf->Rect($x1, $y1, $w1, $h1, 'F');

                    // clickable area (entire box)
                    $pdf->Link($x1, $y1, $w1, $h1, "https://maps.app.goo.gl/ehpLQP2YWEw7SiVK8");

                    // text
                    $pdf->SetFont('Helvetica', 'B', 9);
                    $pdf->SetTextColor(193, 36, 92);

                    $pdf->SetXY($x1, $y1 + 2);
                    $pdf->Cell($w1, 6, '', 0, 0, 'C');


                    // home address
                    $x2 = 10; // box start
                    $y2 = 95; // vertical position 70 fix
                    $w2 = 85; // box width
                    $h2 = 8; // box height

                    // background
                    // $pdf->SetFillColor(255, 240, 245); // soft pink
                    // $pdf->Rect($x2, $y2, $w2, $h2, 'F');

                    // clickable area (entire box)
                    $pdf->Link($x2, $y2, $w2, $h2, "https://maps.app.goo.gl/xszsTP2tVACr4p2SA");

                    // text
                    $pdf->SetFont('Helvetica', 'B', 9);
                    $pdf->SetTextColor(193, 36, 92);

                    $pdf->SetXY($x2, $y2 + 2);
                    $pdf->Cell($w2, 6, '', 0, 0, 'C');
                }

                // -------- ADD QR ON PAGE 4 --------
                if ($pageNo == 4) {

                    $pdf->SetFont('Helvetica', 'B', 6);
                    $pdf->SetTextColor(193, 36, 92);

                    $pageWidth  = $size['width'];

                    $qrSize = 20;

                    // center horizontally
                    $qrX = ($pageWidth - $qrSize) / 2;

                    // near top of page
                    $qrY = 10;

                    // title above QR
                    // $pdf->SetXY(0, $qrY - 8);
                    // $pdf->Cell($pageWidth, 8, 'Scan or click the QR code to view your virtual invitation', 0, 0, 'C');
                    $pdf->SetXY(0, $qrY - 8);
                    $pdf->Cell($pageWidth, 5, 'Scan or click the QR code', 0, 0, 'C');

                    $pdf->SetXY(0, $qrY - 5);
                    $pdf->Cell($pageWidth, 5, 'to view your virtual invitation', 0, 0, 'C');
                    // QR
                    $pdf->Image($qrFile, $qrX, $qrY, $qrSize, $qrSize, 'PNG', $link);


                    // os creation link
                    $x3 = 42; // box start
                    $y3 = 126; // vertical position 
                    $w3 = 20; // box width
                    $h3 = 20; // box height

                    // background
                    // $pdf->SetFillColor(255, 240, 245); // soft pink
                    // $pdf->Rect($x3, $y3, $w3, $h3, 'F');

                    // clickable area (entire box)
                    $pdf->Link($x3, $y3, $w3, $h3, "http://oscreation.in/");

                    // text
                    $pdf->SetFont('Helvetica', 'B', 9);
                    $pdf->SetTextColor(193, 36, 92);

                    $pdf->SetXY($x3, $y3 + 2);
                    $pdf->Cell($w2, 6, '', 0, 0, 'C');

                }
            }

            // Save to CSV
            fputcsv($csvHandle, [$name, $link]);

            // Save to JSON
            $jsonData[] = [
                "name" => $name,
                "url" => $link
            ];

            // -------- SAVE PDF --------
            $fileName = $dir . 'Om & Dhvani Engagement Invitation ' . $safeName . '.pdf';
            $pdf->Output($fileName, 'F');
        }

        // -------- CLOSE EXPORT FILES --------
        fclose($csvHandle);

        file_put_contents(
            $jsonExport,
            json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        echo "Invitations Generated Successfully for " . $inviter;
    }
}
