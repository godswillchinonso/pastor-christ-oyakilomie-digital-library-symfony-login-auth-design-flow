<?php 
	namespace App\Controller\Page\Auth;

	use App\Service\SeoOptimisation;

	use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
	use Symfony\Component\HttpFoundation\Response;
	use Symfony\Component\HttpFoundation\Request;
	use Symfony\Component\Routing\Attribute\Route;


	final class LoginPageController extends AbstractController{


		#[Route("/auth/login", name:"auth_login", methods:["GET","POST"] )]
		public function page(SeoOptimisation $seo,Request $request):Response
		{
			$appConfig = $this->getParameter('app_config');

			$domain=$request->getSchemeAndHttpHost();
			$canonical=$seo->setCanonical($domain."/");


			return $this->render("auth/login.html.twig",[
				"seo"=>[
				    "page_title"=>$seo->title("Login Account | ".$appConfig["name"].""),
				    "description"=>$seo->description($this->description()),
				    "canonical"=>$seo->getCanonical(),
				    "robots"=>$seo->robots(),
				    "author"=>$seo->author($appConfig["name"]),
				]
			]);
		}





		#[Route('/auth/logout', name: 'auth_logout')]
		public function logout(): void
		{
		    // Symfony will intercept this route automatically, so you don’t need any code here
		    throw new \Exception('This method can be blank - it will be intercepted by the logout key on your firewall.');
		}


		public function description():?string
		{
		    $description="
		        Join the Pastor Tibi Peters Digital Library today and access life-transforming messages, teachings, and faith-building resources. Create your free account and begin your spiritual journey in grace and truth.
		    ";

		    return $description;
		}


	}