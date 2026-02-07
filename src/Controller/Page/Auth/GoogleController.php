<?php 
	namespace App\Controller\Page\Auth;

	use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
	use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
	use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
	use Symfony\Component\HttpFoundation\Request;
	use Symfony\Component\Routing\Annotation\Route;
	use Symfony\Component\HttpFoundation\Response;


	final class GoogleController extends AbstractController{


		#[Route("/connect/google", name:"connect_google", methods:["GET"] )]
		    public function connect(ClientRegistry $clientRegistry): Response
		    {
		        return $clientRegistry
		            ->getClient('google')
		            ->redirect(['email', 'profile']);
		    }





		#[Route('/connect/google/check', name: 'connect_google_check')]
	    public function check(): Response
	    {
	        // handled by security
	        return new Response('Google callback');
	    }


	}