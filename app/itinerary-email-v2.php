<?php
declare(strict_types=1);

function hs_itinerary_text_list(mixed $value): array
{
    if (!is_array($value)) {
        return [];
    }
    $items = [];
    foreach ($value as $item) {
        $text = trim(is_scalar($item) ? (string)$item : '');
        if ($text !== '') {
            $items[] = mb_substr($text, 0, 180);
        }
    }
    return array_values(array_unique($items));
}

function hs_itinerary_pills(array $items, string $empty): string
{
    if (!$items) {
        return '<span style="color:#6c7b72">' . hs_e($empty) . '</span>';
    }
    return implode(' ', array_map(
        static fn(string $item): string => '<span style="display:inline-block;margin:3px 4px 3px 0;padding:7px 10px;border-radius:18px;background:#eaf4ff;color:#145da8;font-size:13px">' . hs_e($item) . '</span>',
        $items
    ));
}

function hs_build_itinerary_email_v2(string $name, array $plan, string $plannerUrl): string
{
    $title = mb_substr(trim((string)($plan['title'] ?? 'Custom Himachal Itinerary')), 0, 180);
    $duration = max(1, (int)($plan['duration'] ?? count((array)($plan['days'] ?? []))));
    $pricing = is_array($plan['pricing'] ?? null) ? $plan['pricing'] : [];
    $travellers = is_array($plan['travelers'] ?? null) ? $plan['travelers'] : [];
    $adults = max(0, (int)($travellers['adults'] ?? 0));
    $children = max(0, (int)($travellers['children'] ?? 0));
    $total = max(0, (float)($pricing['total'] ?? 0));
    $included = hs_itinerary_text_list($plan['included_places'] ?? []);
    $avoided = hs_itinerary_text_list($plan['avoided_places'] ?? []);
    $activitiesSelected = hs_itinerary_text_list($plan['optional_activities'] ?? []);

    $daysHtml = '';
    foreach (array_slice((array)($plan['days'] ?? []), 0, 21) as $day) {
        if (!is_array($day)) {
            continue;
        }
        $activitiesHtml = '';
        foreach (array_slice((array)($day['activities'] ?? []), 0, 14) as $activity) {
            if (!is_array($activity)) {
                continue;
            }
            $activityTitle = trim((string)($activity['title'] ?? ''));
            if ($activityTitle === '') {
                continue;
            }
            $time = trim((string)($activity['time'] ?? ''));
            $description = trim((string)($activity['description'] ?? ''));
            $type = trim((string)($activity['type'] ?? ''));
            $activitiesHtml .= '<tr><td style="width:78px;padding:9px 8px 9px 0;vertical-align:top;color:#2383ed;font-weight:bold;font-size:13px">' . hs_e($time ?: 'Plan') . '</td><td style="padding:9px 0;border-bottom:1px solid #edf1ee"><strong style="color:#172c21">' . hs_e($activityTitle) . '</strong>' .
                ($type !== '' ? '<div style="margin-top:3px;color:#2f9560;font-size:12px">' . hs_e($type) . '</div>' : '') .
                ($description !== '' ? '<div style="margin-top:4px;color:#637269;line-height:1.55;font-size:13px">' . hs_e($description) . '</div>' : '') .
                '</td></tr>';
        }
        if ($activitiesHtml === '') {
            $activitiesHtml = '<tr><td style="padding:9px 0;color:#637269">Your trip planner will confirm the detailed stops for this day.</td></tr>';
        }
        $dayNumber = max(1, (int)($day['day'] ?? 1));
        $dateLabel = trim((string)($day['date_label'] ?? $day['date'] ?? ''));
        $dayTitle = trim((string)($day['title'] ?? ('Day ' . $dayNumber)));
        $stay = trim((string)($day['stay'] ?? ''));
        $daysHtml .= '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:14px 0;border:1px solid #dce7df;border-radius:14px;border-collapse:separate;overflow:hidden"><tr><td style="padding:15px 18px;background:#f1f8f3"><span style="display:inline-block;padding:5px 9px;border-radius:14px;background:#2f9560;color:#fff;font-size:12px;font-weight:bold">DAY ' . $dayNumber . '</span>' .
            ($dateLabel !== '' ? '<span style="margin-left:8px;color:#617169;font-size:13px">' . hs_e($dateLabel) . '</span>' : '') .
            '<h3 style="margin:9px 0 0;color:#172c21;font-size:18px">' . hs_e($dayTitle) . '</h3></td></tr><tr><td style="padding:8px 18px 15px"><table role="presentation" width="100%" cellspacing="0" cellpadding="0">' . $activitiesHtml . '</table>' .
            ($stay !== '' ? '<p style="margin:13px 0 0;padding:10px 12px;border-radius:8px;background:#fff7df;color:#604900"><strong>Stay:</strong> ' . hs_e($stay) . '</p>' : '') .
            '</td></tr></table>';
    }

    $pricingHtml = '';
    foreach ((array)($pricing['breakdown'] ?? []) as $line) {
        if (!is_array($line)) {
            continue;
        }
        $pricingHtml .= '<tr><td style="padding:9px 0;border-bottom:1px solid #e3ebe6;color:#43534a">' . hs_e((string)($line['label'] ?? 'Trip item')) . '</td><td style="padding:9px 0;border-bottom:1px solid #e3ebe6;text-align:right;color:#172c21;font-weight:bold">₹' . number_format((float)($line['amount'] ?? 0), 0) . '</td></tr>';
    }
    if ($pricingHtml === '') {
        $pricingHtml = '<tr><td style="padding:9px 0;color:#637269">Final itemised quotation will be shared after availability checks.</td></tr>';
    }

    $summaryRows = [
        'Travel dates' => (string)($plan['date_range'] ?? 'To be confirmed'),
        'Route' => (string)($plan['route'] ?? $plan['destination'] ?? 'Himachal Pradesh'),
        'Travellers' => $adults . ' adult' . ($adults === 1 ? '' : 's') . ($children > 0 ? ', ' . $children . ' child' . ($children === 1 ? '' : 'ren') : ''),
        'Travel style' => (string)($plan['style'] ?? 'Custom'),
        'Travel pace' => (string)($plan['pace'] ?? 'Moderate'),
        'Accommodation' => (string)($plan['accommodation'] ?? 'To be confirmed'),
        'Vehicle' => !empty($plan['transport']) ? (string)($plan['vehicle_type'] ?? 'Private vehicle') : 'Not included',
        'Meals' => (string)($plan['meal_preference'] ?? 'Not included'),
    ];
    $summaryHtml = '';
    foreach ($summaryRows as $label => $value) {
        $summaryHtml .= '<tr><td style="padding:9px 0;border-bottom:1px solid #e3ebe6;color:#637269">' . hs_e($label) . '</td><td style="padding:9px 0;border-bottom:1px solid #e3ebe6;text-align:right;color:#172c21;font-weight:bold">' . hs_e($value ?: 'To be confirmed') . '</td></tr>';
    }

    $safePlannerUrl = hs_e($plannerUrl);
    $safeName = hs_e($name !== '' ? $name : 'Traveller');
    $safeTitle = hs_e($title);
    $dateRoute = hs_e((string)($plan['date_range'] ?? 'Flexible dates')) . ' &nbsp;•&nbsp; ' . hs_e((string)($plan['route'] ?? 'Himachal Pradesh'));

    return '<!doctype html><html><body style="margin:0;padding:0;background:#eef3ef;font-family:Arial,Helvetica,sans-serif;color:#203027"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef3ef"><tr><td align="center" style="padding:24px 10px"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:760px;background:#fff;border-radius:18px;border-collapse:separate;overflow:hidden;box-shadow:0 10px 32px rgba(20,55,35,.12)">' .
        '<tr><td style="padding:25px 30px;background:#123e2a;color:#fff"><table role="presentation" width="100%"><tr><td style="width:58px;vertical-align:middle"><div style="width:48px;height:48px;line-height:48px;text-align:center;border-radius:14px;background:#d5f34a;color:#123e2a;font-size:18px;font-weight:900">HS</div></td><td style="vertical-align:middle"><div style="font-size:23px;font-weight:900">Himachal Stay</div><div style="margin-top:4px;color:#dcebdc;font-size:13px">Let the Mountains Be Your Guide — Dream Trip Today!</div></td></tr></table><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" width="180" alt="Himachal Stay logo" style="display:block;max-width:180px;max-height:68px;margin-top:16px;object-fit:contain"></td></tr>' .
        '<tr><td style="padding:28px 30px"><p style="margin:0 0 9px;color:#526259">Dear ' . $safeName . ',</p><h1 style="margin:0;color:#172c21;font-size:28px;line-height:1.25">' . $safeTitle . '</h1><p style="margin:9px 0 20px;color:#637269">' . $dateRoute . '</p>' .
        '<table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr><td style="padding:13px;text-align:center;border-radius:10px;background:#eaf4ff;color:#145da8;font-weight:bold">' . $duration . ' days</td><td style="width:10px"></td><td style="padding:13px;text-align:center;border-radius:10px;background:#e9f7ef;color:#1d6b48;font-weight:bold">Estimated ₹' . number_format($total, 0) . '</td></tr></table>' .
        '<h2 style="margin:28px 0 8px;color:#172c21;font-size:20px">Trip summary</h2><table role="presentation" width="100%" cellspacing="0" cellpadding="0">' . $summaryHtml . '</table>' .
        '<h2 style="margin:28px 0 8px;color:#172c21;font-size:20px">Your selected places</h2><p style="margin:6px 0"><strong>Must visit:</strong><br>' . hs_itinerary_pills($included, 'No specific must-visit places selected.') . '</p><p style="margin:13px 0 6px"><strong>Places to avoid:</strong><br>' . hs_itinerary_pills($avoided, 'No places excluded.') . '</p><p style="margin:13px 0 6px"><strong>Optional activities:</strong><br>' . hs_itinerary_pills($activitiesSelected, 'No optional activities selected.') . '</p>' .
        '<h2 style="margin:28px 0 8px;color:#172c21;font-size:20px">Day-by-day itinerary</h2>' . $daysHtml .
        '<h2 style="margin:28px 0 8px;color:#172c21;font-size:20px">Estimated price</h2><table role="presentation" width="100%" cellspacing="0" cellpadding="0">' . $pricingHtml . '<tr><td style="padding:13px 0;color:#172c21;font-size:17px;font-weight:900">Estimated total</td><td style="padding:13px 0;text-align:right;color:#1d6b48;font-size:20px;font-weight:900">₹' . number_format($total, 0) . '</td></tr></table>' .
        '<p style="padding:13px 15px;border-radius:10px;background:#fff7df;color:#665019;line-height:1.55;font-size:13px">' . hs_e((string)($plan['disclaimer'] ?? 'Final price depends on dates, seasonal rates and availability. Our team will confirm the quotation before booking.')) . '</p>' .
        '<p style="margin:24px 0;text-align:center"><a href="' . $safePlannerUrl . '" style="display:inline-block;padding:14px 22px;border-radius:9px;background:#2383ed;color:#fff;text-decoration:none;font-weight:900">Send enquiry or book this itinerary</a></p><p style="margin:0;color:#526259;line-height:1.65">For help, call or WhatsApp <strong>+91 9816075319</strong>.<br>Thank you for choosing Himachal Stay.</p></td></tr>' .
        '<tr><td style="padding:18px 30px;background:#f1f6f2;color:#6c7b72;text-align:center;font-size:12px">Himachal Stay · Custom Himachal holidays, stays, taxis and travel planning</td></tr></table></td></tr></table></body></html>';
}
