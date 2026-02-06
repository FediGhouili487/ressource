<?php

namespace App\Repository;

use App\Entity\Ressource;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Ressource>
 */
class RessourceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ressource::class);
    }

    /**
     * Recherche personnalisée par terme (Titre, Type ou Catégorie)
     * @return Ressource[]
     */
    public function findBySearchTerm(string $term): array
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.categorie', 'c') // On joint la catégorie pour pouvoir chercher dedans aussi
            ->where('r.titre LIKE :term')
            ->orWhere('r.type LIKE :term')
            ->orWhere('c.nom LIKE :term')
            ->setParameter('term', '%' . $term . '%')
            ->orderBy('r.datePublication', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // Tu peux aussi ajouter une méthode pour le tri par popularité (vues)
    public function findAllOrderByVues(): array
    {
        return $this->createQueryBuilder('r')
            ->orderBy('r.nbVues', 'DESC')
            ->getQuery()
            ->getResult();
    }
}