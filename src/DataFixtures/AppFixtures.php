<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // Admin
        $admin = new User();
        $admin->setEmail('admin@chocolatie.com');
        $admin->setName('Admin');
        $admin->setLastName('Chocolatiê');
        $admin->setAddress('4 Place Jussieu, 75005, Paris, France');
        $admin->setBirthDate(new \DateTime('1985-03-20'));
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin'));
        $manager->persist($admin);

        // Regular user
        $user = new User();
        $user->setEmail('mariedupont@email.com');
        $user->setName('Marie');
        $user->setLastName('Dupont');
        $user->setAddress('8 rue Sainte-Anne, 75001, Paris, France');
        $user->setBirthDate(new \DateTime('1990-05-15'));
        $user->setRoles(['ROLE_USER']);
        $user->setPassword($this->hasher->hashPassword($user, 'marie123'));
        $manager->persist($user);

        $user2 = new User();
        $user2->setEmail('matthieusegard@email.com');
        $user2->setName('Matthieu');
        $user2->setLastName('Segard');
        $user2->setAddress("Place de l'Opéra, 75009, Paris, France");
        $user->setBirthDate(new \DateTime('2000-03-28'));
        $user2->setRoles(['ROLE_USER']);
        $user2->setPassword($this->hasher->hashPassword($user2, 'marie123'));
        $manager->persist($user2);

        // Categories
        $cat1 = new Category();
        $cat1->setName('Tablettes');
        $cat1->setSlug('tablettes');
        $manager->persist($cat1);

        $cat2 = new Category();
        $cat2->setName('Bonbons');
        $cat2->setSlug('bonbons');
        $manager->persist($cat2);

        $cat3 = new Category();
        $cat3->setName('Coffrets cadeaux');
        $cat3->setSlug('coffrets-cadeaux');
        $manager->persist($cat3);

        $cat4 = new Category();
        $cat4->setName('Boissons chocolatées');
        $cat4->setSlug('boissons-chocolatees');
        $manager->persist($cat4);


        // Products
        $products = [
            ['Tablette Noir 70%', 'Une tablette de chocolat noir intense avec 70% de cacao.', '4.99', 50, $cat1, 'tablette-noir.jpg'],
            ['Tablette Lait Noisette', 'Chocolat au lait onctueux avec des éclats de noisettes grillées.', '4.50', 60, $cat1, 'tablette-lait-noisette.jpg'],
            ['Tablette Blanc Vanille', 'Chocolat blanc doux parfumé à la vanille de Madagascar.', '4.75', 40, $cat1, 'tablette-blanc-vanille.jpg'],
            ['Tablette Noir Orange', 'Chocolat noir relevé de zestes d\'orange confite.', '5.20', 35, $cat1, 'tablette-noir-orange.jpg'],

            ['Truffes au Champagne', 'Délicates truffes au chocolat noir et au champagne.', '9.99', 30, $cat2, 'truffes-champagne.jpg'],
            ['Bonbons Praliné', 'Assortiment de bonbons au praliné noisette et amande.', '7.50', 45, $cat2, 'bonbons-praline.jpg'],
            ['Rochers au Chocolat', 'Rochers croustillants enrobés de chocolat au lait.', '6.99', 50, $cat2, 'rochers-chocolat.jpg'],

            ['Coffret Découverte', 'Un coffret de 12 chocolats pour découvrir nos saveurs.', '19.99', 20, $cat3, 'coffret-decouverte.jpg'],
            ['Coffret Prestige', 'Un coffret de 24 chocolats d\'exception pour les amateurs.', '34.99', 15, $cat3, 'coffret-prestige.jpg'],
            ['Coffret Saint-Valentin', 'Un coffret en forme de cœur avec nos meilleurs chocolats.', '24.99', 25, $cat3, 'coffret-st-valentin.jpg'],

            ['Chocolat Chaud Classique', 'Poudre de cacao pur pour un chocolat chaud onctueux et réconfortant.', '8.99', 40, $cat4, 'chocolat-chaud-classique.jpg'],
            ['Chocolat Chaud Épicé', 'Mélange de cacao et d\'épices douces pour un chocolat chaud original.', '9.50', 30, $cat4, 'chocolat-chaud-epice.jpg'],
        ];

        foreach ($products as [$name, $description, $price, $stock, $category, $imageFilename]) {
            $product = new Product();
            $product->setName($name);
            $product->setDescription($description);
            $product->setPrice($price);
            $product->setStockQuantity($stock);
            $product->setCategory($category);
            $product->setProductImageFilename($imageFilename);
            $manager->persist($product);
        }

        $manager->flush();
    }
}