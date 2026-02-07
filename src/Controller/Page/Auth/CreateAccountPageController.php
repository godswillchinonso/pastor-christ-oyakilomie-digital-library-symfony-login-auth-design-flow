<?php 
	namespace App\Controller\Page\Auth;

	use App\Service\SeoOptimisation;

	use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
	use Symfony\Component\HttpFoundation\Response;
	use Symfony\Component\HttpFoundation\Request;
	use Symfony\Component\Routing\Attribute\Route;

	use App\Entity\User;
	use App\Form\UserFormType;

	final class CreateAccountPageController extends AbstractController{


		#[Route("/", name:"auth_create_account", methods:["GET"] )]
		public function page(SeoOptimisation $seo,Request $request):Response
		{

			$user= new User(); //entity

			$form= $this->createForm(UserFormType::class, $user);

			$appConfig = $this->getParameter('app_config');

			$domain=$request->getSchemeAndHttpHost();
			$canonical=$seo->setCanonical($domain."/auth/create-account");


			return $this->render("auth/create-account.html.twig",[
				"seo"=>[
				    "page_title"=>$seo->title("Create Account | ".$appConfig["name"].""),
				    "description"=>$seo->description($this->description()),
				    "canonical"=>$seo->getCanonical(),
				    "robots"=>$seo->robots(),
				    "author"=>$seo->author($appConfig["name"]),
				],
				"form"=>$form->createView()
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