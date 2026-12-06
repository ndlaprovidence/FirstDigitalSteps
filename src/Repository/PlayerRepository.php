<?php

namespace App\Repository;

use App\Entity\Player;
use App\Entity\Theme;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Player>
 */
class PlayerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Player::class);
    }

    public function PlayerExistById(string $id){
        return $this->count(['id' => $id]) != 0;
    }
    
    public function getPlayerSession(string $id){
       return $this->getPlayerById($id)->getSession();
    }
    
    public function getPlayerById(string $id){
       return $this->findOneBy(['id' => $id]);
    }

    public function completedThemeForPlayer(string $id) {
        $player = $this->getPlayerById($id);
        return $player ? count($player->getCompletedThemes()) : 0;
    }
//    /**
//     * @return Player[] Returns an array of Player objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Player
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
