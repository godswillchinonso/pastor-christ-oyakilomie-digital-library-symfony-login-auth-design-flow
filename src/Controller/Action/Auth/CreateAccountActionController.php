<?php 
	namespace App\Controller\Action\Auth;

	use App\Entity\User;
	use App\Form\UserFormType;
	use App\Repository\UserRepository;


	use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
	use Symfony\Component\HttpFoundation\Response;
	use Symfony\Component\HttpFoundation\Request;
	use Symfony\Component\Routing\Attribute\Route;
	use Doctrine\ORM\EntityManagerInterface;

	use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

	use Symfony\Component\Mailer\MailerInterface;
	use Symfony\Component\Mime\Email;

	use Symfony\Component\HttpFoundation\JsonResponse;

	final class CreateAccountActionController extends AbstractController{
		#[Route('auth/create-account', name:'post_auth_create_account', methods:["POST"] )]

		public function registerAction(
			EntityManagerInterface $em, 
			Request $request,
			UserPasswordHasherInterface $passwordHasher,
			MailerInterface $mailer
		):Response
		{

			$userEntity= new User();
			$form = $this->createForm(UserFormType::class, $userEntity);

			$form->handleRequest($request);

			if ($form->isSubmitted()) {

				if ($form->isValid()) {

					//get client ip address
					$ip= $request->getClientIp();
					$userEntity->setIpAddress($ip);


					//hashing password
					$plaintextPassword=$form->get("password")->getData(); //$password=$userEntity->getPassword()

					$hashedPassword = $passwordHasher->hashPassword($userEntity, $plaintextPassword );
					$userEntity->setPassword($hashedPassword);


					//date object
					$date= new \DateTime("now", new \DateTimeZone("Africa/Lagos"));
					$userEntity->setDate($date);

					$em->persist($userEntity);
					$em->flush();



					//send email
					$htmlBodyContent= $this->renderView("email_templates/user_registration_email.html.twig",[
						"user"=>$userEntity
					]);


					$emailContent = (new Email())
			            ->from('Pastor Tibi Peters <info@godswillchinonsosonex.online>')
			            ->to($userEntity->getEmail())
			            ->replyTo('contact@godswillchinonsosonex.online')
			            ->subject('Welcome to '.$this->getParameter("app_config")["name"]."!")
			            ->html($htmlBodyContent);

			        $mailer->send($emailContent);

			        $this->addFlash("success","Dear ".$user->getFullname().", your account has been created successfully. You can now login to access your dashboard portal. ");

			        return $this->redirectToRoute("auth_login");

				}else{
					foreach ($form->getErrors(true) as $error) {
						$this->addFlash('danger',$error->getMessage());
					}

				}

			}

			return $this->render('auth/create-account.html.twig', [
			     'form' => $form->createView(),
			]);
		}





		#[Route('auth/create-account/check-input', name:'post_auth_create_account_check_input', methods:["POST"] )]
		public function checkUserInputAndValidate(
			UserRepository $repository,
			Request $request
		):JsonResponse

		{

			$field = $request->request->get('field');
			$value = $request->request->get('value');


			if (!$field || $value === null) {
		        return $this->json(['message' => 'Invalid request'], 400);
		    }


	        //check if records already exist
	        if (in_array($field, ['email', 'username','phone'])) {
                $exists = $repository->findOneBy([$field => $value]);

                if ($exists) {
                    return $this->json([
                        'message' => ucfirst($field) . ' already exists.'
                    ]);
                }
            }



            return $this->json([
                'message' => ''
            ]);

		}
	}