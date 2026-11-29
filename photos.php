<?php
/**
 * Central photo library for Travel Planner.
 * Every destination, hotel and package picks its photo from here, so images
 * can be changed in ONE place. Values are Unsplash photo IDs.
 */
function tp_img($id, $w = 900, $q = 82) {
    return 'https://images.unsplash.com/' . $id . '?auto=format&fit=crop&w=' . (int)$w . '&q=' . (int)$q;
}

/** Destination photos: several per place so cards can look different. First = main. */
function tp_destination_map() {
    return [
        'goa'         => ['photo-1512343879784-a960bf40e7f2','photo-1519046904884-53103b34b206','photo-1587922546307-776227941871'],
        'kashmir'     => ['photo-1595815771614-ade9d652a65d','photo-1609766857041-ed402ea8069a','photo-1593181629936-11c609b8db9b'],
        'jaipur'      => ['photo-1477587458883-47145ed94245','photo-1599661046827-dacff0c0f09a','photo-1603262110263-fb0112e7cc33'],
        'rajasthan'   => ['photo-1524492412937-b28074a5d7da','photo-1477587458883-47145ed94245','photo-1599661046827-dacff0c0f09a'],
        'manali'      => ['photo-1626621341517-bbf3d9990a23','photo-1464822759023-fed622ff2c3b'],
        'himachal'    => ['photo-1626621341517-bbf3d9990a23','photo-1464822759023-fed622ff2c3b'],
        'shimla'      => ['photo-1597167660052-f13d4a1e8d3b','photo-1626621341517-bbf3d9990a23'],
        'bali'        => ['photo-1537996194471-e657df975ab4','photo-1533105079780-92b9be482077'],
        'switzerland' => ['photo-1530122037265-a5f1f91d3b99','photo-1519681393784-d120267933ba'],
        'agra'        => ['photo-1548013146-72479768bada','photo-1564507592333-c60657eea523','photo-1587474260584-136574528ed5'],
        'kerala'      => ['photo-1602216056096-3b40cc0b9944','photo-1593693397690-362cb9666fc2'],
        'ladakh'      => ['photo-1581793745862-99fde7fa73d2','photo-1506905925346-21bda4d32df4'],
        'udaipur'     => ['photo-1615836245337-f5b9b2303f10','photo-1590050752117-23a9d7fc7c63'],
        'andaman'     => ['photo-1589395937772-f67057e7e6b5','photo-1582972236019-ea4af5ffe587'],
        'varanasi'    => ['photo-1561361513-2d000a50f0dc','photo-1627938823193-1b2d9d5b3a43'],
        'rishikesh'   => ['photo-1545126178-862cdb469409','photo-1591018653367-5f8f1a6ff2ce'],
        'darjeeling'  => ['photo-1622308644420-b20142dc993c','photo-1544634076-a90160ddf44c'],
        'hampi'       => ['photo-1620766165457-a8025baa82e0'],
        'mysore'      => ['photo-1600100397608-f010f4b5e8c2'],
        'dubai'       => ['photo-1512453979798-5ea266f8880c','photo-1518684079-3c830dcef090'],
        'singapore'   => ['photo-1525625293386-3f8f99389edd','photo-1565967511849-76a60a516170'],
        'paris'       => ['photo-1502602898657-3e91760cbb34','photo-1499856871958-5b9627545d1a'],
        'london'      => ['photo-1513635269975-59663e0ac1ad','photo-1486299267070-83823f5448dd'],
        'tokyo'       => ['photo-1540959733332-eab4deaced31','photo-1536098561742-ca998e48cbcc'],
        'istanbul'    => ['photo-1524231757912-21f4fe3a7200','photo-1541432901042-2d8bd64b4a9b'],
        'nepal'       => ['photo-1544735716-392fe2489ffa','photo-1605640840605-14ac1855827b'],
        'maldives'    => ['photo-1514282401047-d79a71a590e8','photo-1573843981267-be1999ff37cd'],
        'santorini'   => ['photo-1570077188670-e3a8d69ac5ff','photo-1613395877344-13d4a8e0d49e'],
        'jaisalmer'   => ['photo-1524492412937-b28074a5d7da','photo-1599661046827-dacff0c0f09a'],
        'amritsar'    => ['photo-1514222134-b57cbb8ce073','photo-1588096344356-9b497d6b2f6d'],
        'kutch'       => ['photo-1524492412937-b28074a5d7da','photo-1506905925346-21bda4d32df4'],
        'sikkim'      => ['photo-1622308644420-b20142dc993c','photo-1544735716-392fe2489ffa'],
        'meghalaya'   => ['photo-1602216056096-3b40cc0b9944','photo-1593693397690-362cb9666fc2'],
        'coorg'       => ['photo-1593693397690-362cb9666fc2','photo-1602216056096-3b40cc0b9944'],
        'pondicherry' => ['photo-1512343879784-a960bf40e7f2','photo-1519046904884-53103b34b206'],
        'ooty'        => ['photo-1593693397690-362cb9666fc2','photo-1622308644420-b20142dc993c'],
        'gir'         => ['photo-1546182990-dffeafbe841d','photo-1516426122078-c23e76319801'],
        'mumbai'      => ['photo-1570168007204-dfb528c6958f','photo-1567157577867-05ccb1388e66'],
        'thailand'    => ['photo-1528181304800-259b08848526','photo-1552465011-b4e21bf6e79a'],
    ];
}

/** Photo pool for hotel categories, chosen from words in the hotel name. */
function tp_hotel_pools() {
    return [
        'beach'    => ['photo-1571896349842-33c89424de2d','photo-1540541338287-41700207dee6','photo-1520250497591-112f2f40a3f4'],
        'palace'   => ['photo-1564501049412-61c2a3083791','photo-1551882547-ff40c63fe5fa','photo-1542314831-068cd1dbfeeb'],
        'heritage' => ['photo-1561501900-3701fa6a0864','photo-1564501049412-61c2a3083791','photo-1584132967334-10e028bd69f7'],
        'mountain' => ['photo-1445019980597-93fa8acb246c','photo-1584132967334-10e028bd69f7','photo-1578683010236-d716f9a3f461'],
        'lake'     => ['photo-1566073771259-6a8506099945','photo-1445019980597-93fa8acb246c','photo-1582719508461-905c673771fd'],
        'boutique' => ['photo-1618773928121-c32242e63f39','photo-1611892440504-42a792e24d32','photo-1590490360182-c33d57733427'],
        'city'     => ['photo-1551882547-ff40c63fe5fa','photo-1542314831-068cd1dbfeeb','photo-1596394516093-501ba68a0ba6'],
    ];
}

function tp_pick($list, $seed) {
    if (!$list) return 'photo-1501785888041-af3ef285b470';
    return $list[abs(crc32((string)$seed)) % count($list)];
}

/** All photo IDs for a destination name (substring match). */
function tp_destination_photos($name) {
    $n = strtolower((string)$name);
    foreach (tp_destination_map() as $key => $ids) {
        if (strpos($n, $key) !== false) return $ids;
    }
    return ['photo-1501785888041-af3ef285b470'];
}

/** Photo for a destination card; $variant picks a different shot of the same place. */
function tp_destination_photo($name, $variant = 0) {
    $ids = tp_destination_photos($name);
    return $ids[$variant % count($ids)];
}

/** Photo for a tour package (varies by package so two Goa packages look different). */
function tp_package_photo($destination, $packageName = '') {
    return tp_pick(tp_destination_photos($destination), $destination . '|' . $packageName);
}

/** Photo for a hotel, matched to its name / location / room type. */
function tp_hotel_photo($hotelName, $location = '', $roomType = '') {
    $t = strtolower($hotelName . ' ' . $location . ' ' . $roomType);
    $pools = tp_hotel_pools();
    $cat = 'city';
    $rules = [
        'beach'    => ['beach','sea','shell','coast','island','bay','villas','goa','andaman','maldives','bali','pondicherry','santorini','thailand'],
        'palace'   => ['palace','royal','grand','taj','rambagh','raj'],
        'heritage' => ['haveli','heritage','fort','mahal','pink city','jaisalmer','kutch','amritsar','mysore','hampi'],
        'mountain' => ['snow','peak','pine','valley','cottage','himalay','manali','shimla','ladakh','darjeeling','nepal','hill','kashmir','sikkim','meghalaya','coorg','ooty','switzerland','gir','lodge','camp'],
        'lake'     => ['lake','houseboat','backwater','kerala','udaipur','dal ','resort'],
        'boutique' => ['boutique','inn','stay','suite'],
    ];
    foreach ($rules as $c => $words) {
        foreach ($words as $w) { if (strpos($t, $w) !== false) { $cat = $c; break 2; } }
    }
    return tp_pick($pools[$cat], $hotelName);
}

/** Second-choice URL used automatically if the first image fails to load. */
function tp_backup_url($id, $w = 900) {
    $backups = ['photo-1501785888041-af3ef285b470','photo-1507525428034-b723cf961d3e','photo-1469474968028-56623f02e42e'];
    return tp_img($backups[abs(crc32($id)) % count($backups)], $w);
}
