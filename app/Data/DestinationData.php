<?php
namespace App\Data;

class DestinationData
{
    public static function all(){
        return [
                    [    
                        'id' => 1,
                        'country' => 'Indonesia',
                        'languages' => ['Indonesian'],
                        'currency' => '',
                        'description' => "Bali, known as the \"Island of the Gods,\" is a popular vacation destination with stunning scenery, vibrant culture, and diverse customs. Its beaches, such as Kuta and Seminyak, are perfect for surfing and tanning. Hikers may visit the natural treasures like Mount Batur and Tukad Cepung Waterfall, while Nusa Penida and Gili Island are best choices for water sports. Bali's cultural diversity is evident through temples, art galleries, and vibrant celebrations like Nyepi. Visitors can explore rice terraces and local marketplaces in Ubud, the center of Balinese culture. See our best offers, and start your Bali journey today!",
                        'images' => ['/images/destination/idn.jpg'],
                        'tripDuration' => '',
                        'bestTimeVisit' => [['date' => '', 'title' => ''], ['date' => '', 'title' => '']],
                        'timezone' => '',
                        'status' => true,
                    ],
                    [
                        'id' => 2,
                        'country' => 'Philippines',
                        'languages' => ['English', 'Tagalog'],
                        'currency' => '',
                        'description' => "Composed of over 7,000 breathtaking islands, the Philippines is best known for their stunning beaches like Boracay and Palawan, offering rich marine biodiveristy, as well as cultural heritage as seen in historical places like Intramuros in Manila, and festivals like the vibrant Sinulog. Siargao and Tubbataha Reefs are ideal for those who seek water adventures, while food enthusiasts may enjoy every region as Filipino food caters to a wide range of palates. Locals' kindness and hospitality make every trip worthwhile. Check the best offers for an unforgettable trip to the Philippines!",
                        'images' => ['images/destination/ph.jpeg'],
                        'tripDuration' => '',
                        'bestTimeVisit' => [['date' => '', 'title' => ''], ['date' => '', 'title' => '']],
                        'timezone' => 'PHT (UTC+8)',
                        'status' => true,
                    ],
                    [
                        'id' => 3,
                        'country' => 'Singapore ',
                        'languages' => ['', ''],
                        'currency' => '',
                        'description' => "Singapore is a vibrant city-state known for its blend of modernity and tradition. Visitors can enjoy stunning architecture, abundant flora at the Gardens by the Bay and the Marina Bay Sands, and a variety of food options, including Michelin-starred restaurants and hawker areas. Sentosa Island offers stunning beaches and attractions like the S.E.A. Aquarium. Universal Studios Singapore offers thrilling entertainment for all ages. Singapore is also a culturally diverse country, with areas like Little India, Chinatown, and Kampong Glam offering customs and lively marketplaces. Whether you're looking for action or leisure, Singapore offers a memorable experience. Start your trip to Singapore by browsing our top offers!",
                        'images' => ['images/destination/sg.jpg'],
                        'tripDuration' => '',
                        'bestTimeVisit' => [['date' => '', 'title' => ''], ['date' => '', 'title' => '']],
                        'timezone' => '',
                        'status' => true,
                    ],
        ];
    }
    public static function find($id){
        return collect(self::all())->firstWhere('id', $id);
    }
}

