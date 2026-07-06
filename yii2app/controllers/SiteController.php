<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\ContactForm;
use app\models\LoginForm;
use app\models\VideoRepository;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        private readonly Security $security,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Strona główna. Obsługuje też wyszukiwanie przez ?q=...
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $query = (string) Yii::$app->request->get('q', '');

        if (trim($query) !== '') {
            $videos = VideoRepository::search($query);
        } else {
            $videos = VideoRepository::all();
        }

        return $this->render('index', [
            'videos' => $videos,
            'query' => $query,
        ]);
    }

    /**
     * Strona odtwarzania pojedynczego filmu.
     *
     * @throws NotFoundHttpException
     */
    public function actionWatch(int $id): string
    {
        $video = VideoRepository::findById($id);

        if ($video === null) {
            throw new NotFoundHttpException('Nie znaleziono filmu.');
        }

        return $this->render('watch', [
            'video' => $video,
            'related' => VideoRepository::related($id),
        ]);
    }

    /**
     * Shorts — krótkie filmy w pionowym formacie.
     */
    public function actionShorts(): string
    {
        // demo: bierzemy filmy o najkrótszym czasie trwania jako "shorts"
        $videos = VideoRepository::all();
        usort($videos, static fn (array $a, array $b): int => strcmp($a['duration'], $b['duration']));
        $videos = array_slice($videos, 0, 8);

        return $this->render('shorts', ['videos' => $videos]);
    }

    /**
     * Subskrypcje — lista kanałów i ich najnowsze filmy.
     */
    public function actionSubscriptions(): string
    {
        $channels = VideoRepository::channels();
        $byChannel = [];
        foreach ($channels as $channel) {
            $byChannel[$channel] = VideoRepository::byChannel($channel);
        }

        return $this->render('subscriptions', ['byChannel' => $byChannel]);
    }

    /**
     * Twój kanał — demo strona własnego kanału użytkownika.
     */
    public function actionChannel(): string
    {
        $myChannel = 'CodeSchool';
        $videos = VideoRepository::byChannel($myChannel);

        return $this->render('channel', [
            'channelName' => $myChannel,
            'videos' => $videos,
        ]);
    }

    /**
     * Historia oglądania (demo — stały zestaw).
     */
    public function actionHistory(): string
    {
        $videos = VideoRepository::byIds([7, 2, 11, 5, 14, 9]);

        return $this->render('history', ['videos' => $videos]);
    }

    /**
     * Playlisty (demo — kilka predefiniowanych list).
     */
    public function actionPlaylists(): string
    {
        $playlists = [
            ['name' => 'Nauka programowania', 'ids' => [1, 9, 16]],
            ['name' => 'Kuchnia weekendowa', 'ids' => [3, 11]],
            ['name' => 'Podróże marzeń', 'ids' => [4, 12]],
        ];

        foreach ($playlists as &$playlist) {
            $playlist['videos'] = VideoRepository::byIds($playlist['ids']);
        }
        unset($playlist);

        return $this->render('playlists', ['playlists' => $playlists]);
    }

    /**
     * Polubione filmy (demo — stały zestaw).
     */
    public function actionLiked(): string
    {
        $videos = VideoRepository::byIds([3, 4, 8, 6, 13]);

        return $this->render('liked', ['videos' => $videos]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin(): Response|string
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm($this->security);

        if ($model->load($this->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }
}
