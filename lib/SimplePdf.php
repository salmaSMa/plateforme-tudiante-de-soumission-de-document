<?php
final class SimplePdf
{
    /** @var string[] */
    private $lines = [];

    public function title($title)
    {
        $this->lines[] = strtoupper($title);
        $this->lines[] = str_repeat('-', min(70, strlen($title) + 8));
        $this->lines[] = '';
    }

    public function line($line = '')
    {
        $this->lines[] = $line;
    }

    public function output($filename)
    {
        $content = "BT\n/F1 11 Tf\n50 790 Td\n14 TL\n";
        foreach ($this->lines as $line) {
            foreach ($this->wrap($line, 92) as $part) {
                $content .= '(' . $this->escape($part) . ") Tj\nT*\n";
            }
        }
        $content .= "ET";

        $objects = [];
        $objects[] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objects[] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>";
        $objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $objects[] = "<< /Length " . strlen($content) . " >>\nstream\n{$content}\nendstream";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $number = $index + 1;
            $pdf .= "{$number} 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= str_pad((string) $offsets[$i], 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xref}\n%%EOF";

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }

    /** @return string[] */
    private function wrap($text, $width)
    {
        $text = trim($this->normalize($text));
        if ($text === '') {
            return [''];
        }

        return explode("\n", wordwrap($text, $width, "\n", true));
    }

    private function normalize($text)
    {
        $map = [
            'Ã©' => 'e', 'Ã¨' => 'e', 'Ãª' => 'e', 'Ã«' => 'e',
            'Ã ' => 'a', 'Ã¢' => 'a', 'Ã¤' => 'a',
            'Ã®' => 'i', 'Ã¯' => 'i',
            'Ã´' => 'o', 'Ã¶' => 'o',
            'Ã¹' => 'u', 'Ã»' => 'u', 'Ã¼' => 'u',
            'Ã§' => 'c',
            'Ã‰' => 'E', 'Ãˆ' => 'E', 'Ã€' => 'A', 'Ã‡' => 'C',
        ];

        return strtr($text, $map);
    }

    private function escape($text)
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}

