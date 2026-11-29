<?php
/**
 * Destination knowledge base: used by destination, package and hotel detail pages
 * and by search. Add a new place by adding one line to tp_destinations().
 * Format: 'Name' => [region, tagline, best time, [attractions...]]
 */
function tp_destinations() {
    return [
    'Goa'        => ['India','Beach escapes, sunsets & coastal stays','Nov – Feb',['Baga & Calangute beaches','Old Goa churches','Dudhsagar Falls','Fort Aguada sunset','Anjuna flea market','Spice plantation tour']],
    'Kashmir'    => ['India','Alpine lakes and breathtaking mountains','Apr – Oct',['Dal Lake shikara ride','Gulmarg gondola','Pahalgam valley','Mughal Gardens','Sonamarg glaciers','Houseboat stay']],
    'Jaipur'     => ['India','Hawa Mahal, royal forts and colourful bazaars','Oct – Mar',['Amber Fort','City Palace','Hawa Mahal','Jantar Mantar','Nahargarh sunset','Johari Bazaar']],
    'Manali'     => ['India','Mountain air, scenic roads and adventure','Mar – Jun, Dec – Jan',['Solang Valley','Rohtang Pass','Hadimba Temple','Old Manali cafés','Beas river rafting','Jogini Falls']],
    'Bali'       => ['International','Tropical hideaways and island experiences','Apr – Oct',['Ubud rice terraces','Tanah Lot temple','Uluwatu cliff temple','Mount Batur sunrise trek','Seminyak beach','Nusa Penida day trip']],
    'Switzerland'=> ['International','Lakeside villages and dramatic peaks','Jun – Sep, Dec – Feb',['Interlaken','Jungfraujoch','Lucerne Chapel Bridge','Zermatt & Matterhorn','Lake Geneva','Glacier Express']],
    'Agra'       => ['India','The iconic Taj Mahal and Mughal history','Oct – Mar',['Taj Mahal at sunrise','Agra Fort','Mehtab Bagh','Fatehpur Sikri','Itmad-ud-Daulah','Kinari Bazaar']],
    'Kerala'     => ['India','Serene backwaters, tea gardens and palms','Sep – Mar',['Alleppey houseboat','Munnar tea gardens','Kovalam beach','Periyar wildlife','Kathakali show','Ayurvedic spa']],
    'Ladakh'     => ['India','High mountain passes and blue alpine lakes','May – Sep',['Pangong Lake','Nubra Valley','Khardung La','Leh Palace','Thiksey Monastery','Magnetic Hill']],
    'Udaipur'    => ['India','Lake palaces and romantic sunset views','Sep – Mar',['City Palace','Lake Pichola boat ride','Saheliyon Ki Bari','Jag Mandir','Sajjangarh Monsoon Palace','Bagore Ki Haveli show']],
    'Andaman'    => ['India','Clear turquoise water and quiet beaches','Nov – May',['Radhanagar Beach','Havelock snorkelling','Cellular Jail light show','Ross Island','Elephant Beach','Neil Island']],
    'Dubai'      => ['International','Skyline views, desert adventures and luxury','Nov – Mar',['Burj Khalifa','Desert safari','Dubai Mall & fountain','Palm Jumeirah','Dhow cruise','Old Dubai souks']],
    'Singapore'  => ['International','Gardens, waterfront sights and city lights','Feb – Apr',['Gardens by the Bay','Sentosa island','Marina Bay Sands','Night Safari','Chinatown','Hawker centre food trail']],
    'Paris'      => ['International','Cafés, art and romantic streets','Apr – Jun, Sep – Oct',['Eiffel Tower','Louvre Museum','Seine river cruise','Montmartre','Palace of Versailles','Champs-Élysées']],
    'London'     => ['International','Historic landmarks and lively neighbourhoods','May – Sep',['Tower of London','Buckingham Palace','London Eye','British Museum','Thames cruise','Camden Market']],
    'Tokyo'      => ['International','Neon streets, temples and modern culture','Mar – May, Oct – Nov',['Senso-ji Temple','Shibuya Crossing','Meiji Shrine','Akihabara','Tsukiji outer market','Mount Fuji day trip']],
    'Istanbul'   => ['International','Mosques, bazaars and Bosphorus views','Apr – Jun, Sep – Nov',['Hagia Sophia','Blue Mosque','Grand Bazaar','Bosphorus cruise','Topkapi Palace','Galata Tower']],
    'Nepal'      => ['International','Himalayan trails and peaceful mountain towns','Mar – May, Sep – Nov',['Kathmandu Durbar Square','Pashupatinath Temple','Swayambhunath','Phewa Lake, Pokhara','Sarangkot sunrise','Chitwan safari']],
    'Maldives'   => ['International','Overwater villas and crystal-clear lagoons','Nov – Apr',['Overwater villa stay','Snorkelling with reef fish','Sandbank picnic','Sunset dolphin cruise','Island hopping','Spa by the sea']],
    'Varanasi'   => ['India','Ganga ghats, evening aarti and ancient lanes','Oct – Mar',['Ganga aarti at Dashashwamedh','Sunrise boat ride','Kashi Vishwanath','Sarnath','Old city food walk','Assi Ghat']],
    'Rishikesh'  => ['India','River rafting, yoga and Himalayan foothills','Sep – Jun',['White-water rafting','Laxman Jhula','Ganga aarti at Triveni Ghat','Yoga & meditation','Beatles Ashram','Neer Garh waterfall']],
    'Darjeeling' => ['India','Tea estates and sunrise over Kanchenjunga','Mar – May, Oct – Dec',['Tiger Hill sunrise','Toy train ride','Happy Valley tea estate','Batasia Loop','Himalayan Mountaineering Institute','Peace Pagoda']],
    'Santorini'  => ['International','Whitewashed villages above the Aegean','May – Oct',['Oia sunset','Fira town','Red Beach','Caldera cruise','Wine tasting','Amoudi Bay']],
    'Thailand'   => ['International','Island beaches, temples and street food','Nov – Mar',['Phi Phi islands','Grand Palace, Bangkok','Phuket old town','James Bond Island','Floating market','Thai cooking class']],
    'Shimla'     => ['India','Colonial charm and pine-covered hills','Mar – Jun, Dec – Jan',['Mall Road','Kufri snow point','Jakhu Temple','The Ridge','Toy train ride','Christ Church']],
    'Rajasthan'  => ['India','Forts, deserts and royal heritage','Oct – Mar',['Jaipur Amber Fort','Jodhpur Mehrangarh','Udaipur lakes','Desert camp night','Camel safari','Folk music evening']],
    'Jaisalmer'  => ['India','The golden city in the Thar desert','Oct – Mar',['Jaisalmer Fort','Sam sand dunes','Patwon Ki Haveli','Gadisar Lake','Camel safari','Desert camp night']],
    'Amritsar'   => ['India','Golden Temple glow and Punjabi flavour','Oct – Mar',['Golden Temple','Wagah Border ceremony','Jallianwala Bagh','Partition Museum','Amritsari kulcha trail','Durgiana Temple']],
    'Kutch'      => ['India','White salt desert and handicraft villages','Nov – Feb',['White Rann of Kutch','Kala Dungar viewpoint','Bhuj Aina Mahal','Handicraft villages','Mandvi beach','Rann Utsav tents']],
    'Sikkim'     => ['India','Monasteries, snow peaks and high lakes','Mar – May, Oct – Dec',['Gangtok MG Marg','Tsomgo Lake','Nathula Pass','Rumtek Monastery','Yumthang Valley','Pelling & Kanchenjunga view']],
    'Meghalaya'  => ['India','Living root bridges, waterfalls and clouds','Oct – May',['Living root bridges','Dawki crystal river','Nohkalikai Falls','Mawlynnong village','Shillong Peak','Umiam Lake']],
    'Coorg'      => ['India','Coffee estates, mist and waterfalls','Oct – Mar',['Coffee plantation walk','Abbey Falls','Raja\'s Seat','Dubare elephant camp','Talacauvery','Namdroling Monastery']],
    'Pondicherry'=> ['India','French Quarter lanes and seaside cafés','Oct – Mar',['French Quarter walk','Promenade Beach','Auroville','Paradise Beach','Aurobindo Ashram','Cafés on Rue Suffren']],
    'Mysore'     => ['India','Royal palaces and silk-scented streets','Oct – Mar',['Mysore Palace','Chamundi Hills','Brindavan Gardens','Devaraja Market','St. Philomena\'s Church','Srirangapatna']],
    'Hampi'      => ['India','Boulder landscapes and ruins of an empire','Oct – Feb',['Virupaksha Temple','Vittala Temple stone chariot','Hemakuta Hill sunset','Lotus Mahal','Tungabhadra coracle ride','Matanga Hill sunrise']],
    'Ooty'       => ['India','Blue-hill tea gardens and toy train rides','Oct – Jun',['Nilgiri Mountain Railway','Botanical Gardens','Ooty Lake','Doddabetta Peak','Tea factory visit','Pykara Falls']],
    'Gir'        => ['India','Home of the Asiatic lion','Dec – Mar',['Gir lion safari','Devaliya Safari Park','Kamleshwar Dam','Somnath Temple','Tulsi Shyam hot springs','Diu day trip']],
    'Mumbai'     => ['India','Sea-facing city of cinema and street food','Nov – Feb',['Gateway of India','Marine Drive sunset','Elephanta Caves','Colaba Causeway','Bollywood studio tour','Street food trail']],
    ];
}

/** Look up a destination by (partial) name. Returns array with keys: name, region, tagline, best, attractions. */
function tp_dest_info($name) {
    $n = strtolower(trim((string)$name));
    foreach (tp_destinations() as $key => $v) {
        if ($n !== '' && (strpos($n, strtolower($key)) !== false)) {
            return ['name'=>$key,'region'=>$v[0],'tagline'=>$v[1],'best'=>$v[2],'attractions'=>$v[3]];
        }
    }
    return ['name'=>ucfirst($name),'region'=>'India','tagline'=>'A journey worth taking','best'=>'Year-round','attractions'=>['Local sightseeing','Cultural experiences','Local cuisine','Scenic viewpoints','Markets and shopping']];
}

/** Day-by-day itinerary built from the destination's attractions. */
function tp_itinerary($destination, $days) {
    $info = tp_dest_info($destination); $a = $info['attractions']; $days = max(1,(int)$days);
    $out = [];
    for ($d = 1; $d <= $days; $d++) {
        if ($d === 1) { $out[] = ['Arrival & welcome', "Arrive in {$info['name']}, meet your representative and transfer to your hotel. Check in, freshen up and enjoy a relaxed first evening. Light local exploration if time allows."]; }
        elseif ($d === $days && $days > 1) { $out[] = ['Leisure & departure', "Enjoy a leisurely breakfast and last-minute shopping or photos. Check out and transfer to the airport or station with memories to keep."]; }
        else {
            $mid = max(1, $days - 2); $n = count($a); $k = $d - 2;
            $from = (int)floor($k * $n / $mid); $to = (int)floor(($k + 1) * $n / $mid);
            if ($to <= $from) { $slice = [$a[$k % $n]]; } else { $slice = array_slice($a, $from, $to - $from); }
            $first = $slice[0]; $rest = array_slice($slice, 1);
            $text = "Start with $first" . ($rest ? ', then ' . implode(' and ', $rest) : '') . ". Lunch at a recommended local place, with free time in the evening to relax or explore on your own.";
            $out[] = ["Explore: $first", $text];
        }
    }
    return $out;
}

function tp_package_inclusions() {
    return ['Hotel stay with daily breakfast','Airport / station transfers','Sightseeing by private vehicle','Local guide where mentioned','All applicable taxes'];
}
function tp_package_exclusions() {
    return ['Flights or train tickets (book via Transport)','Lunch and dinner unless stated','Personal expenses and tips','Entry tickets not mentioned in the itinerary'];
}

/** Hotel amenities by star rating. */
function tp_hotel_amenities($stars, $name = '') {
    $base = ['Free Wi-Fi','Air conditioning','24-hour reception','Daily housekeeping'];
    if ($stars >= 3) $base = array_merge($base, ['Restaurant','Room service','Complimentary breakfast']);
    if ($stars >= 4) $base = array_merge($base, ['Swimming pool','Airport pick-up on request','Travel desk']);
    if ($stars >= 5) $base = array_merge($base, ['Spa & wellness','Fine-dining restaurant','Concierge','Fitness centre']);
    return $base;
}
function tp_hotel_about($h) {
    $info = tp_dest_info($h['location']);
    $tier = $h['star_rating'] >= 5 ? 'a luxurious' : ($h['star_rating'] == 4 ? 'a comfortable, well-appointed' : 'a friendly and good-value');
    return $h['hotel_name'] . ' is ' . $tier . ' stay in ' . $info['name'] . '. Your ' . strtolower($h['room_type']) . ' is a relaxed base for exploring ' . $info['tagline'] . '. ' .
           'Most travellers visit between ' . $info['best'] . ', when the weather is at its best.';
}
