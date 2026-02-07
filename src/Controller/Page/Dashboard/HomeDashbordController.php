<?php 
	namespace App\Controller\Page\Dashboard;

	use App\Service\SeoOptimisation;

	use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
	use Symfony\Component\HttpFoundation\Response;
	use Symfony\Component\HttpFoundation\Request;
	use Symfony\Component\Routing\Attribute\Route;


	final class HomeDashbordController extends AbstractController{


		#[Route("/dashboard", name:"dashboard", methods:["GET","POST"] )]
		public function page(SeoOptimisation $seo,Request $request):Response
		{
			$appConfig = $this->getParameter('app_config');

			$domain=$request->getSchemeAndHttpHost();
			$canonical=$seo->setCanonical($domain."/");

			if (!$this->getUser()) {
			    return $this->redirectToRoute('auth_login');
			}

			return $this->render("dashboard/dashboard.html.twig",[
				"seo"=>[
				    "page_title"=>$seo->title("Login Account | ".$appConfig["name"].""),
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