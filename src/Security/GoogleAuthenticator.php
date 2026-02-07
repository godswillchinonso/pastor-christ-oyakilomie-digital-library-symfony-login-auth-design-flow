<?php  

    // src/Security/GoogleAuthenticator.php

    namespace App\Security;

    use App\Entity\User;
    use App\Repository\UserRepository;
    use Doctrine\ORM\EntityManagerInterface;
    use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
    use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
    use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

    use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

    class GoogleAuthenticator extends AbstractAuthenticator
    {
        public function __construct(
            private ClientRegistry $clientRegistry,
            private UserRepository $userRepository,
            private EntityManagerInterface $em,
            private UrlGeneratorInterface $urlGenerator
        ) {}

        public function supports(Request $request): ?bool
        {
            return $request->attributes->get('_route') === 'connect_google_check';
        }

        public function authenticate(Request $request): SelfValidatingPassport
        {
            $client = $this->clientRegistry->getClient('google');
            $accessToken = $client->getAccessToken();
            $googleUser = $client->fetchUserFromToken($accessToken);

            return new SelfValidatingPassport(
                new UserBadge($googleUser->getId(), function () use ($googleUser) {
                    $user = $this->userRepository->findOneBy([
                        'id' => $googleUser->getId(),
                    ]);

                    if (!$user) {
                        $user = new User();
                        $user->setId($googleUser->getId());
                        $user->setEmail($googleUser->getEmail());
                        $user->setFullname($googleUser->getName());

                        $this->em->persist($user);
                        $this->em->flush();
                    }

                    return $user;
                })
            );
        }

        public function onAuthenticationSuccess(Request $request, $token, string $firewallName): ?Response
        {
            return new RedirectResponse($this->urlGenerator->generate('dashboard'));
        }

        public function onAuthenticationFailure(Request $request, \Throwable $exception): ?Response
        {
            return new Response('Google login failed');
        }
    }
