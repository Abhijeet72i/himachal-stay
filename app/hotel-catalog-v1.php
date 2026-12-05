<?php
declare(strict_types=1);

function hs_hotel_catalog_v1(): array
{
    $shared = [
        '/content-media/2023/04/Hotel-Willow-Banks-768x512.jpg',
        '/content-media/2023/04/Hotel-Marina-768x576.jpg',
        '/content-media/2023/04/Hotel-Landmark-Shimla-768x514.jpg',
        '/content-media/2023/02/Hotel-Mountain-Top-1-768x576.jpg',
        '/content-media/2023/02/Ambika-Bliss-Hotel-768x512.jpg',
        '/content-media/2023/09/Indraprastha-Resort-Dharamshala-600x369.jpg',
        '/content-media/2023/09/Hotel-Seven-Seas-Dharamshala-600x369.jpg',
        '/content-media/2024/03/Hotel-Royal-Castle-Kasol-600x369.jpg',
        '/content-media/2023/10/hotel-mount-view-dalhousie-600x369.jpg',
    ];
    $rows = [
        ['hotel-willow-banks','Hotel Willow Banks','Shimla',2500,'Luxury','Mall Road, Shimla',$shared[0],'Save up to 20%','A refined Mall Road stay with convenient access to Shimla’s shopping, cafés and heritage attractions.'],
        ['hotel-marina','Hotel Marina','Shimla',1800,'Comfort','Central Shimla',$shared[1],'Popular stay','A comfortable city hotel for couples and families who want central access and local sightseeing support.'],
        ['hotel-landmark-shimla','Hotel Landmark Shimla','Shimla',1800,'Comfort','Near Mall Road, Shimla',$shared[2],'Family choice','A practical family-friendly base near Mall Road with easy connections for Kufri and local sightseeing.'],
        ['hotel-mountain-top','Hotel Mountain Top','Manali',1800,'Comfort','Hadimba Road, Manali',$shared[3],'Mountain view','A peaceful Manali stay close to Hadimba Temple with mountain views and convenient local taxi access.'],
        ['ambika-bliss-hotel','Ambika Bliss Hotel','Manali',1000,'Budget','Manali town',$shared[4],'Budget deal','An affordable Manali base suited to travellers prioritising sightseeing, transport access and value.'],
        ['indraprastha-resort','Indraprastha Resort','Dharamshala',2500,'Luxury','Dharamshala',$shared[5],'Resort offer','A scenic resort-style stay for relaxed Dharamshala holidays, family trips and longer mountain breaks.'],
        ['hotel-seven-seas','Hotel Seven Seas','Dharamshala',1800,'Comfort','McLeod Ganj Road',$shared[6],'Partner rate','A comfortable property positioned for Dharamshala and McLeod Ganj sightseeing.'],
        ['hotel-royal-castle','Hotel Royal Castle','Kasol',1000,'Budget','Kasol, Parvati Valley',$shared[7],'Valley stay','A value-focused Kasol stay for Parvati Valley explorers, groups and short mountain breaks.'],
        ['hotel-mount-view','Hotel Mount View','Dalhousie',1800,'Comfort','Dalhousie',$shared[8],'Scenic deal','A scenic Dalhousie hotel suited to couples, families and travellers exploring Khajjiar.'],
    ];
    $catalog = [];
    foreach ($rows as $index => $row) {
        [$slug,$name,$destination,$rate,$type,$location,$image,$offer,$overview] = $row;
        $gallery = [$image];
        for ($offset = 1; count($gallery) < 5; $offset++) {
            $gallery[] = $shared[($index + $offset) % count($shared)];
        }
        $catalog[$slug] = [
            'slug'=>$slug,'name'=>$name,'destination'=>$destination,'rate'=>$rate,'type'=>$type,
            'location'=>$location,'image'=>$image,'gallery'=>$gallery,'offer'=>$offer,'overview'=>$overview,
            'rating'=>'New partner','guests'=>4,'beds'=>2,
            'amenities'=>['Free Wi-Fi','Parking assistance','Daily housekeeping','Family rooms','Hot water','Local taxi support','Meal-plan options','Power backup'],
            'transport'=>['Airport / station transfers','Private taxi desk','Local sightseeing support','Tour pickup coordination'],
            'faq'=>[
                ['Is the displayed price final?','It is a seasonal starting rate per room/night. We confirm final availability, taxes and inclusions before payment.'],
                ['Can I add taxi and sightseeing?','Yes. Add your pickup and sightseeing requirements while booking and our team will prepare a combined quotation.'],
                ['Can families and groups book multiple rooms?','Yes, subject to availability. Select the number of guests and rooms in the booking form.'],
                ['How will I receive confirmation?','After the hotel confirms availability, Himachal Stay sends the confirmation and payment details by email or WhatsApp.'],
            ],
        ];
    }
    return $catalog;
}
