<?php
declare(strict_types=1);

namespace ControlBit\Dto\Tests\Bridge\Symfony\App\Controller;

use ControlBit\Dto\Attribute\RequestDto;
use ControlBit\Dto\Contract\Mapper\MapperInterface;
use ControlBit\Dto\Tests\Bridge\Symfony\App\Entity\SimpleEntity;
use ControlBit\Dto\Tests\Resources\AssertedDto;
use ControlBit\Dto\Tests\Resources\NestedDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Uid\Uuid;

final class DtoController extends AbstractController
{
    public function __construct(private MapperInterface $mapper)
    {
    }

    public function basic(#[RequestDto] NestedDto $dto): Response
    {
        return $this->json($dto);
    }

    public function asserted(#[RequestDto] AssertedDto $dto): Response
    {
        return $this->json($dto);
    }

    public function path(#[RequestDto] AssertedDto $dto): Response
    {
        return $this->json($dto);
    }

    public function performance(): Response
    {
        $body = [];

        for($i=0; $i<1_000; $i++){
            $body[] = ['id' => Uuid::v7(), 'count' => \random_int(1, PHP_INT_MAX)];
        }

        $start = \microtime(true);
        $this->mapper->mapCollection($body, SimpleEntity::class);
        $duration = (\microtime(true) - $start);

        return $this->json($duration);
    }
}