<?php
/**
 * GSRTC E-Ticket PDF Generator powered by FPDF (lib/fpdf or fpdf/fpdf.php).
 * Renders an A4 GSRTC branded bus journey E-Ticket solely from verified database records.
 */

require_once __DIR__ . '/fpdf/fpdf.php';

class GsrtcTicketPdf extends FPDF
{
    /** @var float Left content margin inside outer card */
    public float $cardLeft = 14.0;
    /** @var float Outer card width on A4 (210 - 28 = 182mm) */
    public float $cardWidth = 182.0;
    /** @var float Inner padded left edge */
    public float $innerLeft = 18.0;
    /** @var float Inner padded width */
    public float $innerWidth = 174.0;

    public function safeText($value): string
    {
        $text = trim((string)$value);
        $text = str_replace(["\r\n", "\r", "\n"], ' ', $text);
        $text = preg_replace('/\s+/', ' ', $text) ?? '';
        // Replace common UTF-8 symbols not in Windows-1252
        $text = str_replace(["\xE2\x82\xB9", "\xE2\x80\xA2", "\xE2\x80\x93", "\xE2\x80\x94", "\xE2\x86\x92"], ['Rs.', '|', '-', '-', '->'], $text);
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
            if ($converted !== false) {
                $text = $converted;
            }
        }
        return $text;
    }

    public function fitFontSize(string $style, float $maxPt, float $minPt, float $maxWidth, string $safeStr): void
    {
        $size = $maxPt;
        $this->SetFont('Arial', $style, $size);
        while ($size > $minPt && $this->GetStringWidth($safeStr) > $maxWidth) {
            $size -= 0.5;
            $this->SetFont('Arial', $style, $size);
        }
    }

    public function fmtRs(float $amount): string
    {
        return 'Rs. ' . number_format($amount, 2);
    }

    public function countLines(float $width, string $txt): int
    {
        $cw = $this->CurrentFont['cw'] ?? [];
        if ($width <= 0) {
            return 1;
        }
        $wmax = ($width - 2 * $this->cMargin) * 1000 / max(1, $this->FontSize);
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] === "\n") {
            $nb--;
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c === "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c === ' ') {
                $sep = $i;
            }
            $l += $cw[$c] ?? 500;
            if ($l > $wmax) {
                if ($sep === -1) {
                    if ($i === $j) {
                        $i++;
                    }
                } else {
                    $i = $sep + 1;
                }
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else {
                $i++;
            }
        }
        return $nl;
    }

    public function drawSectionHeading(string $title): void
    {
        $this->SetX($this->innerLeft);
        $this->SetFont('Arial', 'B', 9.5);
        $this->SetTextColor(0, 47, 108); // #002f6c
        $this->Cell($this->innerWidth, 6, $this->safeText($title), 0, 1, 'L');

        $y = $this->GetY();
        $this->SetDrawColor(50, 202, 235); // #32caeb
        $this->SetLineWidth(0.6);
        $this->Line($this->innerLeft, $y, $this->innerLeft + $this->innerWidth, $y);
        $this->SetLineWidth(0.2);
        $this->SetY($y + 2.2);
    }

    /**
     * Draw a synchronized multi-column label/value grid row where every cell shares the tallest wrapped height.
     */
    public function drawLabeledGridRow(array $cells): void
    {
        $startX = $this->innerLeft;
        $startY = $this->GetY();

        $maxValLines = 1;
        foreach ($cells as $cell) {
            $w = (float)$cell['w'] - 4.0;
            $fontStyle = $cell['bold'] ?? true ? 'B' : '';
            $fontSize = (float)($cell['size'] ?? 9.0);
            $this->SetFont('Arial', $fontStyle, $fontSize);
            $lines = $this->countLines($w, $this->safeText($cell['value'] ?? ''));
            if ($lines > $maxValLines) {
                $maxValLines = $lines;
            }
        }

        $rowHeight = max(11.5, 6.2 + ($maxValLines * 4.2) + 1.8);
        $curX = $startX;

        foreach ($cells as $cell) {
            $w = (float)$cell['w'];
            $fillRgb = $cell['fill'] ?? [255, 255, 255];
            $this->SetFillColor($fillRgb[0], $fillRgb[1], $fillRgb[2]);
            $this->SetDrawColor(214, 224, 236);
            $this->Rect($curX, $startY, $w, $rowHeight, 'DF');

            // Uppercase label
            $this->SetXY($curX + 2.0, $startY + 1.6);
            $this->SetFont('Arial', 'B', 6.8);
            $this->SetTextColor(100, 116, 139);
            $this->Cell($w - 4.0, 3.6, strtoupper($this->safeText($cell['label'] ?? '')), 0, 1, 'L');

            // Value text
            $fontStyle = ($cell['bold'] ?? true) ? 'B' : '';
            $fontSize = (float)($cell['size'] ?? 9.0);
            $valColor = $cell['color'] ?? [15, 23, 42];
            $this->SetXY($curX + 2.0, $startY + 5.6);
            $this->SetFont('Arial', $fontStyle, $fontSize);
            $this->SetTextColor($valColor[0], $valColor[1], $valColor[2]);
            $this->MultiCell($w - 4.0, 4.1, $this->safeText($cell['value'] ?? ''), 0, 'L');

            $curX += $w;
        }

        $this->SetXY($startX, $startY + $rowHeight);
    }

    public function drawFareRow(string $desc, string $calc, string $amt, bool $isHeader = false, bool $isTotal = false): void
    {
        $startX = $this->innerLeft;
        $startY = $this->GetY();
        $w1 = 80.0;
        $w2 = 58.0;
        $w3 = 36.0;
        $h = $isTotal ? 9.0 : ($isHeader ? 7.5 : 7.2);

        if ($isTotal) {
            $this->SetFillColor(0, 47, 108); // #002f6c
            $this->SetDrawColor(0, 47, 108);
            $this->SetTextColor(255, 255, 255);
            $this->SetFont('Arial', 'B', 9.5);
        } elseif ($isHeader) {
            $this->SetFillColor(241, 245, 249);
            $this->SetDrawColor(203, 213, 225);
            $this->SetTextColor(0, 47, 108);
            $this->SetFont('Arial', 'B', 8.0);
        } else {
            $this->SetFillColor(255, 255, 255);
            $this->SetDrawColor(226, 232, 240);
            $this->SetTextColor(30, 41, 59);
            $this->SetFont('Arial', '', 8.5);
        }

        $this->SetXY($startX, $startY);
        $this->Cell($w1, $h, '  ' . $this->safeText($desc), 1, 0, 'L', true);
        $this->Cell($w2, $h, '  ' . $this->safeText($calc), 1, 0, 'L', true);
        $this->Cell($w3, $h, $this->safeText($amt) . '  ', 1, 1, 'R', true);

        if ($isTotal) {
            // Subtle Sky Cyan accent bar at bottom of total row
            $yEnd = $this->GetY();
            $this->SetFillColor(50, 202, 235);
            $this->Rect($startX, $yEnd, $this->innerWidth, 1.0, 'F');
            $this->SetY($yEnd + 1.0);
        }
    }
}

function generate_gsrtc_ticket_pdf_bytes(array $ticket, array $fare_parts): string
{
    $pdf = new GsrtcTicketPdf('P', 'mm', 'A4');
    $pdf->SetMargins(14, 14, 14);
    $pdf->SetAutoPageBreak(false);
    $pdf->SetTitle('GSRTC E-Ticket #' . (int)$ticket['booking_id']);
    $pdf->SetAuthor('GSRTC Bus Booking System');
    $pdf->SetCreator('FPDF ' . FPDF::VERSION);
    $pdf->AddPage();

    $bookingId = (int)$ticket['booking_id'];
    $txnId = (string)$ticket['transaction_id'];
    $adultCount = (int)$ticket['adult'];
    $childCount = (int)$ticket['child'];
    $totalPassengers = $adultCount + $childCount;
    $amountPaid = (float)$ticket['amount'];
    $unitFare = (float)($fare_parts['unit_fare'] ?? 0.0);

    $source = !empty($ticket['route_from_place']) ? (string)$ticket['route_from_place'] : 'GSRTC Origin';
    $destination = !empty($ticket['route_to_place']) ? (string)$ticket['route_to_place'] : 'GSRTC Destination';
    $routeName = !empty($ticket['route_name']) ? (string)$ticket['route_name'] : ($source . ' - ' . $destination);
    $busType = !empty($ticket['bt_name']) ? (string)$ticket['bt_name'] : 'GSRTC Scheduled Coach';
    $arrivalTime = !empty($ticket['arrival_time']) ? (string)$ticket['arrival_time'] : 'N/A';
    $departureTime = !empty($ticket['departure_time']) ? (string)$ticket['departure_time'] : 'N/A';
    $duration = !empty($ticket['total_hours']) ? trim((string)$ticket['total_hours']) : '';
    $depotName = !empty($ticket['dm_deponame']) ? trim((string)$ticket['dm_deponame']) : '';
    $singleLadyLabel = (($ticket['single_lady'] ?? '0') === '1') ? 'Yes (Single Lady Priority)' : 'No';

    $paymentMethodLine = (string)$ticket['payment_method'];
    if (!empty($ticket['payment_details'])) {
        $paymentMethodLine .= ' (' . (string)$ticket['payment_details'] . ')';
    }

    $cardX = $pdf->cardLeft;
    $cardY = 14.0;
    $cardW = $pdf->cardWidth;

    // ------------------------------------------------------------------
    // 1. Header Band (#002f6c Navy + GSRTC Logo + #32caeb Sky Cyan Strip)
    // ------------------------------------------------------------------
    $pdf->SetFillColor(0, 47, 108);
    $pdf->Rect($cardX, $cardY, $cardW, 27.0, 'F');

    $logoPath = __DIR__ . '/images/logo3.jpg';
    $titleX = $cardX + 5.0;
    if (is_file($logoPath)) {
        // White pill backdrop behind logo
        $pdf->SetFillColor(255, 255, 255);
        $pdf->Rect($cardX + 4.5, $cardY + 4.5, 25.0, 18.0, 'F');
        $pdf->Image($logoPath, $cardX + 6.0, $cardY + 6.2, 22.0, 14.4);
        $titleX = $cardX + 33.5;
    }

    $pdf->SetXY($titleX, $cardY + 5.5);
    $pdf->SetFont('Arial', 'B', 15.5);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(95, 7.0, 'GSRTC BUS E-TICKET', 0, 1, 'L');

    $pdf->SetXY($titleX, $cardY + 13.0);
    $pdf->SetFont('Arial', '', 8.5);
    $pdf->SetTextColor(183, 236, 250);
    $pdf->Cell(95, 4.5, 'Gujarat State Road Transport Corporation | Official E-Ticket', 0, 1, 'L');

    // Confirmation status badge
    $pdf->SetFillColor(22, 163, 74); // green
    $pdf->Rect($cardX + $cardW - 50.0, $cardY + 5.5, 45.0, 7.5, 'F');
    $pdf->SetXY($cardX + $cardW - 50.0, $cardY + 5.5);
    $pdf->SetFont('Arial', 'B', 8.0);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(45.0, 7.5, 'CONFIRMED | PAID', 0, 1, 'C');

    $pdf->SetXY($cardX + $cardW - 55.0, $cardY + 14.5);
    $pdf->SetFont('Arial', '', 7.5);
    $pdf->SetTextColor(219, 234, 254);
    $pdf->Cell(50.0, 4.2, 'PNR / Booking #' . $bookingId, 0, 1, 'R');

    // Sky Cyan accent divider strip
    $pdf->SetFillColor(50, 202, 235);
    $pdf->Rect($cardX, $cardY + 27.0, $cardW, 2.0, 'F');

    $pdf->SetY($cardY + 33.0);

    // ------------------------------------------------------------------
    // 2. Top Booking Summary Bar (Booking ID, Transaction ID, Date, Status)
    // ------------------------------------------------------------------
    $pdf->drawLabeledGridRow([
        ['w' => 33.0, 'label' => 'Booking ID / PNR', 'value' => '#' . $bookingId, 'size' => 10.0, 'color' => [0, 47, 108], 'fill' => [244, 247, 251]],
        ['w' => 67.0, 'label' => 'Transaction ID', 'value' => $txnId, 'size' => 8.8, 'fill' => [244, 247, 251]],
        ['w' => 38.0, 'label' => 'Booking Date', 'value' => (string)$ticket['booking_date'], 'size' => 9.0, 'fill' => [244, 247, 251]],
        ['w' => 36.0, 'label' => 'Payment Status', 'value' => strtoupper((string)$ticket['payment_status']), 'size' => 9.5, 'color' => [21, 128, 61], 'fill' => [240, 253, 244]],
    ]);

    $pdf->SetY($pdf->GetY() + 4.0);

    // ------------------------------------------------------------------
    // 3. Route Highlights Box (Source -> Destination)
    // ------------------------------------------------------------------
    $routeY = $pdf->GetY();
    $routeH = 26.0;
    $pdf->SetFillColor(239, 246, 255);
    $pdf->SetDrawColor(191, 219, 254);
    $pdf->Rect($pdf->innerLeft, $routeY, $pdf->innerWidth, $routeH, 'DF');

    // Left: Origin
    $pdf->SetXY($pdf->innerLeft + 4.0, $routeY + 3.0);
    $pdf->SetFont('Arial', 'B', 7.0);
    $pdf->SetTextColor(100, 116, 139);
    $pdf->Cell(58.0, 3.8, 'FROM (ORIGIN)', 0, 1, 'L');

    $pdf->SetXY($pdf->innerLeft + 4.0, $routeY + 7.5);
    $pdf->fitFontSize('B', 13.0, 9.0, 56.0, $pdf->safeText($source));
    $pdf->SetTextColor(0, 47, 108);
    $pdf->Cell(58.0, 6.5, $pdf->safeText($source), 0, 1, 'L');

    $pdf->SetXY($pdf->innerLeft + 4.0, $routeY + 15.5);
    $pdf->SetFont('Arial', '', 8.0);
    $pdf->SetTextColor(71, 85, 105);
    $pdf->Cell(58.0, 4.5, 'Arrival: ' . $pdf->safeText($arrivalTime), 0, 1, 'L');

    // Center: Bus Type Pill & Route
    $pdf->SetFillColor(0, 47, 108);
    $pdf->Rect($pdf->innerLeft + 65.0, $routeY + 4.2, 44.0, 6.2, 'F');
    $pdf->SetXY($pdf->innerLeft + 65.0, $routeY + 4.2);
    $pdf->fitFontSize('B', 8.0, 6.0, 41.0, $pdf->safeText($busType));
    $pdf->SetTextColor(50, 202, 235);
    $pdf->Cell(44.0, 6.2, $pdf->safeText($busType), 0, 1, 'C');

    $pdf->SetXY($pdf->innerLeft + 61.0, $routeY + 12.0);
    $pdf->fitFontSize('B', 8.2, 6.5, 50.0, $pdf->safeText($routeName));
    $pdf->SetTextColor(0, 47, 108);
    $pdf->Cell(52.0, 4.5, $pdf->safeText($routeName), 0, 1, 'C');

    $pdf->SetXY($pdf->innerLeft + 61.0, $routeY + 17.2);
    $pdf->SetFont('Arial', '', 7.6);
    $pdf->SetTextColor(100, 116, 139);
    $centerSub = $duration !== '' ? ('Duration: ' . $duration) : 'Scheduled GSRTC Service';
    $pdf->Cell(52.0, 4.2, $pdf->safeText($centerSub), 0, 1, 'C');

    // Right: Destination
    $pdf->SetXY($pdf->innerLeft + 112.0, $routeY + 3.0);
    $pdf->SetFont('Arial', 'B', 7.0);
    $pdf->SetTextColor(100, 116, 139);
    $pdf->Cell(58.0, 3.8, 'TO (DESTINATION)', 0, 1, 'R');

    $pdf->SetXY($pdf->innerLeft + 112.0, $routeY + 7.5);
    $pdf->fitFontSize('B', 13.0, 9.0, 56.0, $pdf->safeText($destination));
    $pdf->SetTextColor(0, 47, 108);
    $pdf->Cell(58.0, 6.5, $pdf->safeText($destination), 0, 1, 'R');

    $pdf->SetXY($pdf->innerLeft + 112.0, $routeY + 15.5);
    $pdf->SetFont('Arial', '', 8.0);
    $pdf->SetTextColor(71, 85, 105);
    $pdf->Cell(58.0, 4.5, 'Departure: ' . $pdf->safeText($departureTime), 0, 1, 'R');

    $pdf->SetY($routeY + $routeH + 5.0);

    // ------------------------------------------------------------------
    // 4. Journey & Schedule Details
    // ------------------------------------------------------------------
    $pdf->drawSectionHeading('Journey & Schedule Details');
    $pdf->drawLabeledGridRow([
        ['w' => 42.0, 'label' => 'Journey Date', 'value' => (string)$ticket['booking_day']],
        ['w' => 42.0, 'label' => 'Bus Type', 'value' => $busType],
        ['w' => 48.0, 'label' => 'Timings (Arr - Dep)', 'value' => $arrivalTime . ' - ' . $departureTime],
        ['w' => 42.0, 'label' => 'Travel Duration', 'value' => ($duration !== '' ? $duration : 'Scheduled')],
    ]);

    $routeCols = [];
    if (!empty($ticket['route_description'])) {
        $routeCols[] = [
            'w' => ($depotName !== '' ? 124.0 : 174.0),
            'label' => 'Route & Via Stops',
            'value' => (string)$ticket['route_description'],
            'bold' => false,
            'size' => 8.2,
        ];
    } else {
        $routeCols[] = [
            'w' => ($depotName !== '' ? 124.0 : 174.0),
            'label' => 'Route Information',
            'value' => $routeName . ' (Schedule #' . $ticket['tt_id'] . ')',
            'bold' => false,
            'size' => 8.5,
        ];
    }
    if ($depotName !== '') {
        $routeCols[] = ['w' => 50.0, 'label' => 'Operating Depot', 'value' => $depotName];
    }
    $pdf->drawLabeledGridRow($routeCols);

    $pdf->SetY($pdf->GetY() + 4.5);

    // ------------------------------------------------------------------
    // 5. Passenger Details & Allocation (no invented seat numbers)
    // ------------------------------------------------------------------
    $pdf->drawSectionHeading('Passenger Details');
    $pdf->drawLabeledGridRow([
        ['w' => 64.0, 'label' => 'Passenger Name', 'value' => (string)$ticket['user_name']],
        ['w' => 44.0, 'label' => 'Contact Number', 'value' => (!empty($ticket['user_mobile']) ? (string)$ticket['user_mobile'] : 'N/A')],
        ['w' => 66.0, 'label' => 'Email Address', 'value' => (!empty($ticket['user_email']) ? (string)$ticket['user_email'] : 'N/A'), 'size' => 8.4],
    ]);
    $pdf->drawLabeledGridRow([
        [
            'w' => 87.0,
            'label' => 'Passenger Count & Priority',
            'value' => $adultCount . ' Adult(s), ' . $childCount . ' Child(ren) (Total: ' . $totalPassengers . ') | Single Lady: ' . $singleLadyLabel,
            'size' => 8.3,
        ],
        [
            'w' => 87.0,
            'label' => 'Seating Information',
            'value' => 'General Coach Seating (' . $totalPassengers . ' seat(s) booked; specific seat numbers are not pre-assigned)',
            'bold' => false,
            'size' => 8.1,
        ],
    ]);

    $pdf->SetY($pdf->GetY() + 4.5);

    // ------------------------------------------------------------------
    // 6. Payment & Fare Breakdown
    // ------------------------------------------------------------------
    $pdf->drawSectionHeading('Payment & Fare Details');
    $pdf->drawFareRow('Description', 'Rate / Details', 'Amount', true, false);

    if ($unitFare > 0) {
        $pdf->drawFareRow(
            'Adult Passenger Fare',
            $adultCount . ' x ' . $pdf->fmtRs($unitFare),
            $pdf->fmtRs((float)$fare_parts['adult_fair'])
        );
        $pdf->drawFareRow(
            'Child Passenger Fare (50% Concession)',
            $childCount . ' x ' . $pdf->fmtRs($unitFare / 2),
            $pdf->fmtRs((float)$fare_parts['child_fair'])
        );
    } else {
        $pdf->drawFareRow(
            'Bus Ticket Fare (' . $totalPassengers . ' Passenger(s))',
            'Standard Schedule Fare',
            $pdf->fmtRs($amountPaid)
        );
    }

    $pdf->drawFareRow(
        'Payment Method & Date',
        $paymentMethodLine,
        (string)$ticket['payment_date']
    );
    $pdf->drawFareRow(
        'TOTAL AMOUNT PAID (' . strtoupper((string)$ticket['payment_status']) . ')',
        'Txn: ' . $txnId,
        $pdf->fmtRs($amountPaid),
        false,
        true
    );

    $pdf->SetY($pdf->GetY() + 5.0);

    // ------------------------------------------------------------------
    // 7. Verification Reference, Customer Support & Travel Reminder Footer
    // ------------------------------------------------------------------
    $verY = $pdf->GetY();
    $pdf->SetFillColor(248, 250, 252);
    $pdf->SetDrawColor(214, 224, 236);
    $pdf->Rect($pdf->innerLeft, $verY, $pdf->innerWidth, 16.0, 'DF');

    $pdf->SetFillColor(0, 47, 108);
    $pdf->Rect($pdf->innerLeft, $verY, 2.2, 16.0, 'F');

    $pdf->SetXY($pdf->innerLeft + 5.0, $verY + 2.2);
    $pdf->SetFont('Arial', 'B', 8.0);
    $pdf->SetTextColor(0, 47, 108);
    $pdf->Cell($pdf->innerWidth - 8.0, 4.2, 'TICKET VERIFICATION & TRAVEL INSTRUCTIONS', 0, 1, 'L');

    $pdf->SetXY($pdf->innerLeft + 5.0, $verY + 6.6);
    $pdf->SetFont('Arial', '', 7.8);
    $pdf->SetTextColor(51, 65, 85);
    $pdf->MultiCell(
        $pdf->innerWidth - 8.0,
        3.9,
        $pdf->safeText(
            'Verify at verify_ticket.php using Booking ID #' . $bookingId . ' & Txn ' . $txnId . '. ' .
            'Arrive at the boarding terminal 15 minutes before departure and carry a valid photo ID.'
        ),
        0,
        'L'
    );

    $footY = $verY + 19.0;
    $pdf->SetFillColor(255, 251, 235);
    $pdf->SetDrawColor(253, 230, 138);
    $pdf->Rect($pdf->innerLeft, $footY, $pdf->innerWidth, 13.5, 'DF');

    $pdf->SetXY($pdf->innerLeft + 3.0, $footY + 2.0);
    $pdf->SetFont('Arial', 'B', 7.6);
    $pdf->SetTextColor(120, 53, 15);
    $pdf->Cell($pdf->innerWidth - 6.0, 4.0, 'GSRTC Passenger Support: Erefund@gsrtc.in | Central Office, Near Ranip Bus Terminal, Ahmedabad - 382480', 0, 1, 'C');

    $pdf->SetXY($pdf->innerLeft + 3.0, $footY + 6.8);
    $pdf->SetFont('Arial', '', 7.4);
    $pdf->Cell($pdf->innerWidth - 6.0, 4.0, 'Academic Demo Payment System | Booking Reference #' . $bookingId . ' | No real money transaction occurred.', 0, 1, 'C');

    $endY = $footY + 18.0;

    // Draw outer framing border around entire ticket card
    $pdf->SetDrawColor(0, 47, 108);
    $pdf->SetLineWidth(0.55);
    $pdf->Rect($cardX, $cardY, $cardW, $endY - $cardY);

    return (string)$pdf->Output('S');
}
