<?php

namespace App\DataFixtures;

use App\Entity\Departement;
use App\Entity\Employe;
use App\Repository\DepartementRepository;
use ContainerCC4UcxN\EntityManagerGhost614a58f;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    
    public function __construct( private readonly EntityManagerInterface $em , private readonly DepartementRepository $repo)
    {
        
    }
    public function load(ObjectManager $manager): void
    {
        //Ajouter des departements
        for ($i = 1; $i <= 10; $i++) {
            $departement =new Departement ();
            $departement->setName('Departement'. $i);
            $departement->setCreateAt(new \DateTimeImmutable());
            $departement->setIsActive(true);
            $this->em->persist($departement);//Generer la requete d'insertion et la stocker dans le cache
            
        }

          $this->em->flush();//execute la requete en bd

          //select * from departement
          $departement=$this->repo->findAll();
          foreach($departement as $departement){
            for($i=1;$i<=10;$i++){
                $employe= new Employe();
                $employe->setName("EmployeFirstName".$i."-".$departement->getName());
                $employe->setCreateAt(new \DateTimeImmutable());
                $employe->setIsActive(true);
                $employe->setDepartement($departement);
                $this->em->persist($employe);
            }
         }
         $this->em->flush();//execute la requete en bd

    }
}
