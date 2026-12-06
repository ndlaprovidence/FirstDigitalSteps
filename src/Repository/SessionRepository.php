<?php

namespace App\Repository;

use App\Entity\Session;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Session>
 */
class SessionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Session::class);
    }

    public function SessionExistByCode(string $Code){
        return $this->count(['Code' => $Code]) != 0;
    }

    public function getSession(string $Code){
       return $this->findOneBy(['Code' => $Code]);
    }
    
    public function SessionIsJoinable(string $Code){
        if (!$this->SessionExistByCode($Code)){
            return false;
        }
       return $this->findOneBy(['Code' => $Code])->isJoinable();
    }
    
    public function SessionHavePlayer(string $Code){
        if (!$this->SessionExistByCode($Code)){
            return false;
        }
        return $this->findOneBy(['Code' => $Code])->getPlayers()->count() != 0;
    }
    
    public function SessionValide(string $Code){
        return $this->SessionHavePlayer($Code) && !$this->getSession($Code)->isStart();
    }

//    /**
//     * @return Session[] Returns an array of Session objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Session
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
