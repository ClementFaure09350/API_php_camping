<?php

namespace App\DataFixtures;

use App\Entity\Media;
use App\Entity\Place;
use App\Entity\Price;
use App\Entity\Reservation;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    // number of generated 'client' users and 'owner' users for fixtures
    private const NUM_CLIENTS = 10;
    private const NUM_OWNERS = 5;

    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public function load(ObjectManager $manager): void
    {
        // ---------- administrative users ----------
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setName('Admin');
        $admin->setLastName('User');
        $admin->setPhoneNumber('0600000000');
        $admin->setCreatedAt(new \DateTime());
        $admin->setIsActive(true);
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'adminpass'));
        $manager->persist($admin);
        $this->addReference('user_admin', $admin);

        // ---------- owners ----------
        $ownerRefs = [];
        for ($i = 1; $i <= self::NUM_OWNERS; $i++) {
            $owner = new User();
            $owner->setEmail("owner{$i}@example.com");
            $owner->setName("Owner{$i}");
            $owner->setLastName("Last{$i}");
            $owner->setPhoneNumber('061000000' . $i);
            $owner->setCreatedAt(new \DateTime());
            $owner->setIsActive(true);
            $owner->setRoles(['ROLE_OWNER']);
            $owner->setPassword($this->passwordHasher->hashPassword($owner, 'password'));
            $manager->persist($owner);
            $this->addReference('user_owner_' . $i, $owner);
            $ownerRefs[] = $owner;
        }

        // ---------- clients ----------
        $clientRefs = [];
        for ($i = 1; $i <= self::NUM_CLIENTS; $i++) {
            $client = new User();
            $client->setEmail("client{$i}@example.com");
            $client->setName("Client{$i}");
            $client->setLastName("Last{$i}");
            $client->setPhoneNumber('062000000' . $i);
            $client->setCreatedAt(new \DateTime());
            $client->setIsActive(true);
            $client->setRoles(['ROLE_USER']);
            $client->setPassword($this->passwordHasher->hashPassword($client, 'password'));
            $manager->persist($client);
            $this->addReference('user_client_' . $i, $client);
            $clientRefs[] = $client;
        }

        // ---------- prices (annexe) ----------
        // values are in centimes (integer cents)
        $priceData = [
            ['name' => 'M-H3', 'value' => 2000],
            ['name' => 'M-H4', 'value' => 2400],
            ['name' => 'M-H5', 'value' => 2700],
            ['name' => 'M-H6-8', 'value' => 3400],
            ['name' => 'Caravane2', 'value' => 1500],
            ['name' => 'Caravane4', 'value' => 1800],
            ['name' => 'Caravane6', 'value' => 2400],
            ['name' => 'Emplacement8', 'value' => 1200],
            ['name' => 'Emplacement12', 'value' => 1400],
            // taxes and pool access kept in cents (e.g. 0.35€ -> 35 cents)
            ['name' => 'taxe_enfant', 'value' => 35],
            ['name' => 'taxe_adulte', 'value' => 60],
            ['name' => 'piscine_enfant', 'value' => 100],
            ['name' => 'piscine_adulte', 'value' => 150],
        ];

        $priceRefs = [];
        foreach ($priceData as $index => $entry) {
            $price = new Price();
            $price->setName($entry['name']);
            $price->setValue($entry['value']);
            $manager->persist($price);
            $this->addReference('price_' . ($index + 1), $price);
            $priceRefs[$entry['name']] = $price;
        }

        $manager->flush();

        // collect price pools by category
        $mhPrices = array_filter($priceRefs, fn($p) => str_starts_with($p->getName(), 'M-H'));
        $carPrices = array_filter($priceRefs, fn($p) => str_starts_with($p->getName(), 'Caravane'));
        $empPrices = array_filter($priceRefs, fn($p) => str_starts_with($p->getName(), 'Emplacement'));

        // ---------- places ----------
        $placeCount = 0;
        // 50 mobile-homes (30 owner, 20 admin)
        for ($k = 1; $k <= 50; $k++) {
            $placeCount++;
            $place = new Place();
            $place->setName('M-H ' . $k);
            $place->setDescription('Mobile‑home ' . $k);
            $place->setCreatedAt(new \DateTime());
            // assign owner or admin
            if ($k <= 30) {
                $place->setUserId($ownerRefs[($k - 1) % count($ownerRefs)]);
            } else {
                $place->setUserId($admin);
            }
            if (!empty($mhPrices)) {
                $place->setPrice($mhPrices[array_rand($mhPrices)]);
            }
            $manager->persist($place);
            $this->addReference('place_' . $placeCount, $place);
        }
        // 10 caravans (admin)
        for ($k = 1; $k <= 10; $k++) {
            $placeCount++;
            $place = new Place();
            $place->setName('Caravane ' . $k);
            $place->setDescription('Caravane ' . $k);
            $place->setCreatedAt(new \DateTime());
            $place->setUserId($admin);
            if (!empty($carPrices)) {
                $place->setPrice($carPrices[array_rand($carPrices)]);
            }
            $manager->persist($place);
            $this->addReference('place_' . $placeCount, $place);
        }
        // 30 emplacements (admin)
        for ($k = 1; $k <= 30; $k++) {
            $placeCount++;
            $place = new Place();
            $place->setName('Emplacement ' . $k);
            $place->setDescription('Emplacement ' . $k);
            $place->setCreatedAt(new \DateTime());
            $place->setUserId($admin);
            if (!empty($empPrices)) {
                $place->setPrice($empPrices[array_rand($empPrices)]);
            }
            $manager->persist($place);
            $this->addReference('place_' . $placeCount, $place);
        }

        $manager->flush();

        // ---------- reservations ----------
        foreach ($clientRefs as $idx => $client) {
            $res = new Reservation();
            $res->setBeginReservation(new \DateTime('+' . ($idx + 1) . ' days'));
            $res->setEndReservation(new \DateTime('+' . ($idx + 3) . ' days'));
            $res->setNbrAdult(rand(1, 4));
            $res->setNbrChildren(rand(0, 3));
            $res->setCreatedAt(new \DateTime());
            $res->setIsPayed(true);
            $res->setUserId($client);
            // pick a random place
            $res->addPlace($this->getReference('place_' . rand(1, $placeCount), Place::class));
            $manager->persist($res);
            $this->addReference('reservation_client_' . ($idx + 1), $res);
        }

        $manager->flush();

        // ---------- media ----------
        for ($i = 1; $i <= 20; $i++) {
            $media = new Media();
            $media->setPath('images/photo' . $i . '.jpg');
            $media->setCreatedAt(new \DateTime());
            $media->setPlace($this->getReference('place_' . rand(1, $placeCount), Place::class));
            $manager->persist($media);
        }

        $manager->flush();
    }
}
