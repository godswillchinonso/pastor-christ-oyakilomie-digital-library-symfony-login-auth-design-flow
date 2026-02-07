<?php 
	namespace App\Controller\Page\Auth;

	use App\Service\SeoOptimisation;

	use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
	use Symfony\Component\HttpFoundation\Response;
	use Symfony\Component\HttpFoundation\Request;
	use Symfony\Component\Routing\Attribute\Route;


	final class ForgotPasswordController extends AbstractController{


		#[Route("/auth/forgot-password", name:"auth_forgotpassword", methods:["GET"] )]
		public function page(SeoOptimisation $seo,Request $request):Response
		{
			$appConfig = $this->getParameter('app_config');

			$domain=$request->getSchemeAndHttpHost();
			$canonical=$seo->setCanonical($domain."/auth/forgot-password");


			return $this->render("auth/forgot-password.html.twig",[
				"seo"=>[
				    "page_title"=>$seo->title("Forgot Password Recovery | ".$appConfig["name"].""),
				    "description"=>$seo->description($this->description()),
				    "canonical"=>$seo->getCanonical(),
				    "robots"=>$seo->robots(),
				    "author"=>$seo->author($appConfig["name"]),
				]
			]);
		}





		

		public function description():?string
		{
		    $description="
		        Join the Pastor Tibi Peters Digital Library today and access life-transforming messages, teachings, and faith-building resources. Create your free account and begin your spiritual journey in grace and truth.
		    ";

		    return $description;
		}


	}