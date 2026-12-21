-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:8889
-- Время создания: Дек 19 2026 г., 07:40
-- Версия сервера: 8.0.44
-- Версия PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `nursery`
--

-- --------------------------------------------------------

--
-- Структура таблицы `comment`
--

CREATE TABLE `comment` (
  `id` int NOT NULL,
  `id_plant` int NOT NULL,
  `id_user` int NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `comment`
--

INSERT INTO `comment` (`id`, `id_plant`, `id_user`, `text`, `created_at`) VALUES
(1, 51, 2, 'проверка', '2026-12-18 13:12:25');

-- --------------------------------------------------------

--
-- Структура таблицы `plant`
--

CREATE TABLE `plant` (
  `id` int NOT NULL,
  `id_category` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latin_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(8,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `plant`
--

INSERT INTO `plant` (`id`, `id_category`, `name`, `latin_name`, `description`, `price`, `image`) VALUES
(1, 6, 'Ель обыкновенная', 'Picea abies', 'Быстрорастущая ель с густой тёмно-зелёной хвоей и свисающими веточками. Очень зимостойкая, переносит полутень. Подходит для живых изгородей и одиночных посадок.', 18.00, 'picea-abies.jpg'),
(2, 6, 'Ель колючая голубая', 'Picea pungens \'Glauca\'', 'Ель с жёсткой сизо-голубой хвоей. Устойчива к засухе и городскому воздуху, растёт медленно и красиво выглядит круглый год.', 45.00, 'picea-pungens.jpg'),
(3, 6, 'Пихта корейская', 'Abies koreana', 'Компактная пихта с мягкой хвоей. Уже в молодом возрасте даёт декоративные фиолетовые шишки, которые стоят на ветках вертикально, как свечи.', 55.00, 'abies-koreana.jpg'),
(4, 7, 'Туя западная \'Смарагд\'', 'Thuja occidentalis \'Smaragd\'', 'Узкая колонновидная туя с изумрудной хвоей, которая не буреет зимой. Популярна для живых изгородей, хорошо переносит стрижку.', 25.00, 'thuja-smaragd.jpg'),
(5, 7, 'Туя западная', 'Thuja occidentalis', 'Неприхотливое вечнозелёное дерево с плоскими чешуйчатыми веточками. Растёт на любых почвах, легко формируется стрижкой.', 15.00, 'thuja-occidentalis.jpg'),
(6, 8, 'Можжевельник казацкий', 'Juniperus sabina', 'Стелющийся кустарник высотой до 1 м, быстро разрастается вширь. Засухоустойчив, подходит для склонов и альпийских горок.', 20.00, 'juniperus-sabina.jpg'),
(7, 8, 'Можжевельник обыкновенный', 'Juniperus communis', 'Колючий хвойный кустарник с сине-чёрными ягодами-шишками. Очень зимостойкий, любит солнце и песчаные почвы.', 22.00, 'juniperus-communis.jpg'),
(8, 8, 'Можжевельник горизонтальный', 'Juniperus horizontalis', 'Почвопокровный можжевельник с длинными стелющимися побегами. Образует плотный хвойный ковёр высотой 10–20 см.', 25.00, 'juniperus-horizontalis.jpg'),
(9, 9, 'Сосна горная', 'Pinus mugo', 'Медленнорастущая сосна с округлой кроной. Не боится морозов и ветра, хорошо смотрится в каменистых садах.', 35.00, 'pinus-mugo.jpg'),
(10, 9, 'Тис ягодный', 'Taxus baccata', 'Теневыносливое хвойное растение с плоской тёмной хвоей и красными «ягодами». Хвоя и семена ядовиты. Отлично переносит стрижку.', 40.00, 'taxus-baccata.jpg'),
(11, 9, 'Лиственница европейская', 'Larix decidua', 'Хвойное дерево, которое на зиму сбрасывает хвою. Осенью окрашивается в золотисто-жёлтый цвет. Растёт быстро.', 30.00, 'larix-decidua.jpg'),
(12, 10, 'Берёза повислая', 'Betula pendula', 'Стройное дерево с белой корой и лёгкой ажурной кроной. Неприхотлива, быстро растёт, любит солнце.', 20.00, 'betula-pendula.jpg'),
(13, 10, 'Липа мелколистная', 'Tilia cordata', 'Долговечное дерево с сердцевидными листьями. В начале лета цветёт душистыми цветками — хороший медонос.', 28.00, 'tilia-cordata.jpg'),
(14, 10, 'Дуб черешчатый', 'Quercus robur', 'Мощное долговечное дерево с широкой кроной и лопастными листьями. Растёт медленно, может жить сотни лет.', 32.00, 'quercus-robur.jpg'),
(15, 10, 'Клён остролистный', 'Acer platanoides', 'Дерево с густой кроной и крупными лапчатыми листьями, осенью жёлто-оранжевыми. Подходит для аллей и парков.', 26.00, 'acer-platanoides.jpg'),
(16, 11, 'Рябина обыкновенная', 'Sorbus aucuparia', 'Небольшое дерево с перистыми листьями и яркими гроздьями оранжево-красных ягод, которые держатся до зимы.', 18.00, 'sorbus-aucuparia.jpg'),
(17, 11, 'Яблоня декоративная \'Роялти\'', 'Malus × purpurea \'Royalty\'', 'Яблоня с пурпурными листьями и малиново-розовыми цветками. Мелкие тёмно-красные плоды украшают дерево осенью.', 38.00, 'malus-royalty.jpg'),
(18, 11, 'Ива цельнолистная \'Хакуро-Нишики\'', 'Salix integra \'Hakuro-nishiki\'', 'Ива с пёстрыми бело-розово-зелёными листьями. Часто выращивается на штамбе в виде шара.', 24.00, 'salix-hakuro-nishiki.jpg'),
(19, 15, 'Гортензия метельчатая \'Ванилла Фрейз\'', 'Hydrangea paniculata \'Vanille Fraise\'', 'Соцветия-метёлки сначала белые, затем становятся клубнично-розовыми. Цветёт с июля до заморозков.', 30.00, 'hydrangea-vanille-fraise.jpg'),
(20, 15, 'Гортензия метельчатая', 'Hydrangea paniculata', 'Кустарник с крупными конусовидными соцветиями. Зимостойкая, цветёт на побегах текущего года.', 22.00, 'hydrangea-paniculata.jpg'),
(21, 15, 'Гортензия древовидная', 'Hydrangea arborescens', 'Кустарник с крупными шаровидными белыми соцветиями. Любит полутень и влажную почву.', 20.00, 'hydrangea-arborescens.jpg'),
(22, 16, 'Спирея японская \'Литтл Принцесс\'', 'Spiraea japonica \'Little Princess\'', 'Компактный кустарник высотой до 60 см с розовыми щитками соцветий. Подходит для бордюров.', 14.00, 'spiraea-little-princess.jpg'),
(23, 16, 'Спирея японская \'Голдфлейм\'', 'Spiraea japonica \'Goldflame\'', 'Весной молодые листья красно-оранжевые, летом золотисто-жёлтые. Цветёт розовыми соцветиями.', 14.00, 'spiraea-goldflame.jpg'),
(24, 16, 'Спирея ниппонская', 'Spiraea nipponica', 'Густой кустарник, в начале лета сплошь покрывается белыми цветками.', 16.00, 'spiraea-nipponica.jpg'),
(25, 16, 'Спирея Вангутта \'Голд Фонтейн\'', 'Spiraea × vanhouttei \'Gold Fountain\'', 'Кустарник с дугообразными побегами, жёлтыми листьями и белыми соцветиями весной.', 18.00, 'spiraea-gold-fountain.jpg'),
(26, 17, 'Сирень обыкновенная', 'Syringa vulgaris', 'Классический кустарник с ароматными сиреневыми метёлками в мае. Зимостойкий и долговечный.', 20.00, 'syringa-vulgaris.jpg'),
(27, 17, 'Форзиция средняя', 'Forsythia × intermedia', 'Одна из первых цветёт весной: ярко-жёлтые цветки появляются раньше листьев.', 16.00, 'forsythia.jpg'),
(28, 17, 'Вейгела цветущая', 'Weigela florida', 'Кустарник с розовыми цветками-колокольчиками. Цветёт в мае–июне, иногда повторно в конце лета.', 18.00, 'weigela-florida.jpg'),
(29, 17, 'Калина \'Бульдонеж\'', 'Viburnum opulus \'Roseum\'', 'Калина с крупными шарообразными белыми соцветиями — «снежными шарами». Плодов не образует.', 22.00, 'viburnum-roseum.jpg'),
(30, 17, 'Рододендрон кэтевбинский', 'Rhododendron catawbiense', 'Вечнозелёный кустарник с кожистыми листьями и крупными сиренево-фиолетовыми цветками. Нужна кислая почва.', 45.00, 'rhododendron.jpg'),
(31, 17, 'Лапчатка кустарниковая', 'Dasiphora fruticosa', 'Неприхотливый кустарник, цветёт жёлтыми цветками всё лето — с июня до осени.', 12.00, 'dasiphora-fruticosa.jpg'),
(32, 13, 'Пузыреплодник \'Диаболо\'', 'Physocarpus opulifolius \'Diabolo\'', 'Кустарник с тёмно-пурпурными листьями. Хорошо стрижётся и подходит для живых изгородей.', 16.00, 'physocarpus-diabolo.jpg'),
(33, 13, 'Дёрен белый \'Элегантиссима\'', 'Cornus alba \'Elegantissima\'', 'Кустарник с бело-зелёными пёстрыми листьями. Зимой украшает сад красными побегами.', 14.00, 'cornus-elegantissima.jpg'),
(34, 13, 'Дёрен белый \'Сибирика\'', 'Cornus alba \'Sibirica\'', 'Дёрен с ярко-коралловыми побегами, которые особенно заметны зимой на снегу.', 14.00, 'cornus-sibirica.jpg'),
(35, 13, 'Барбарис Тунберга \'Адмирейшн\'', 'Berberis thunbergii \'Admiration\'', 'Карликовый барбарис с красными листьями и золотистой каймой. Высота до 50 см.', 18.00, 'berberis-admiration.jpg'),
(36, 13, 'Барбарис Тунберга пурпурный', 'Berberis thunbergii f. atropurpurea', 'Колючий кустарник с пурпурной листвой. Неприхотлив, подходит для невысоких изгородей.', 15.00, 'berberis-thunbergii.jpg'),
(37, 13, 'Барбарис Тунберга \'Роуз Глоу\'', 'Berberis thunbergii \'Rose Glow\'', 'Барбарис с пурпурными листьями в розовых крапинках. Яркий акцент в саду.', 18.00, 'berberis-rose-glow.jpg'),
(38, 13, 'Самшит вечнозелёный', 'Buxus sempervirens', 'Вечнозелёный кустарник с мелкими листьями. Классика для бордюров и фигурной стрижки.', 20.00, 'buxus.jpg'),
(39, 13, 'Котонеастер Даммера', 'Cotoneaster dammeri', 'Стелющийся кустарник с мелкими блестящими листьями и красными ягодами. Хороший почвопокровник.', 14.00, 'cotoneaster-dammeri.jpg'),
(40, 14, 'Голубика высокорослая', 'Vaccinium corymbosum', 'Кустарник высотой до 2 м со сладкими синими ягодами. Нужна кислая торфяная почва.', 18.00, 'vaccinium.jpg'),
(41, 18, 'Пион \'Сара Бернар\'', 'Paeonia lactiflora \'Sarah Bernhardt\'', 'Махровый светло-розовый пион с сильным ароматом. Цветёт в июне, растёт на одном месте десятилетиями.', 15.00, 'paeonia.jpg'),
(42, 18, 'Эхинацея пурпурная', 'Echinacea purpurea', 'Многолетник с крупными розово-пурпурными цветками-ромашками. Цветёт с июля по сентябрь, привлекает бабочек.', 8.00, 'echinacea.jpg'),
(43, 18, 'Лаванда узколистная', 'Lavandula angustifolia', 'Ароматный полукустарник с сиреневыми колосками. Любит солнце и сухую почву.', 9.00, 'lavandula.jpg'),
(44, 18, 'Лилейник \'Стелла де Оро\'', 'Hemerocallis \'Stella de Oro\'', 'Низкий лилейник с жёлтыми цветками. Цветёт почти всё лето, очень неприхотлив.', 10.00, 'hemerocallis.jpg'),
(45, 18, 'Астильба \'Фанал\'', 'Astilbe × arendsii \'Fanal\'', 'Теневыносливый многолетник с тёмно-красными пушистыми метёлками. Любит влажную почву.', 10.00, 'astilbe-fanal.jpg'),
(46, 19, 'Мискантус \'Грациллимус\'', 'Miscanthus sinensis \'Gracillimus\'', 'Высокий злак с узкими изящными листьями. Красиво выглядит даже зимой.', 14.00, 'miscanthus.jpg'),
(47, 19, 'Вейник \'Карл Фёрстер\'', 'Calamagrostis × acutiflora \'Karl Foerster\'', 'Прямостоячий злак до 1,5 м с соломенно-жёлтыми метёлками. Держит форму всю зиму.', 12.00, 'calamagrostis.jpg'),
(48, 20, 'Хоста Зибольда \'Элеганс\'', 'Hosta sieboldiana \'Elegans\'', 'Крупная хоста с широкими сизо-голубыми листьями. Отлично растёт в тени.', 12.00, 'hosta-elegans.jpg'),
(49, 21, 'Роза морщинистая', 'Rosa rugosa', 'Неприхотливая роза с ароматными розовыми цветками и крупными оранжевыми плодами. Не требует укрытия на зиму.', 14.00, 'rosa-rugosa.jpg'),
(50, 21, 'Роза \'Вестерланд\'', 'Rosa \'Westerland\'', 'Крупный кустарник с абрикосово-оранжевыми ароматными цветками. Цветёт повторно.', 25.00, 'rosa-westerland.jpg'),
(51, 22, 'Клематис Жакмана', 'Clematis × jackmanii', 'Лиана с крупными фиолетовыми цветками до 12 см. Цветёт всё лето на побегах текущего года.', 16.00, 'clematis.jpg'),
(52, 22, 'Девичий виноград пятилисточковый', 'Parthenocissus quinquefolia', 'Быстрорастущая лиана для стен и заборов. Осенью листья становятся ярко-красными.', 12.00, 'parthenocissus.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `plant_category`
--

CREATE TABLE `plant_category` (
  `id` int NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_parent_category` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `plant_category`
--

INSERT INTO `plant_category` (`id`, `category`, `id_parent_category`) VALUES
(1, 'Хвойные растения', 0),
(2, 'Лиственные деревья', 0),
(3, 'Кустарники', 0),
(4, 'Многолетники', 0),
(5, 'Розы и лианы', 0),
(6, 'Ели и пихты', 1),
(7, 'Туи', 1),
(8, 'Можжевельники', 1),
(9, 'Сосны, тисы, лиственницы', 1),
(10, 'Крупные деревья', 2),
(11, 'Декоративные деревья', 2),
(12, 'Цветущие кустарники', 3),
(13, 'Декоративно-лиственные', 3),
(14, 'Ягодные кустарники', 3),
(15, 'Гортензии', 12),
(16, 'Спиреи', 12),
(17, 'Сирень, калина и другие', 12),
(18, 'Цветущие многолетники', 4),
(19, 'Декоративные злаки', 4),
(20, 'Хосты', 4),
(21, 'Розы', 5),
(22, 'Лианы', 5);

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `login`, `email`, `password_hash`, `created_at`) VALUES
(1, 'student', 'student@example.com', '$2y$10$42NVrLS.9JdM4bsAoo7/OO5R.U1iq97.6KnsDeROXBoR2Rh5kAiny', '2026-12-09 10:22:06'),
(2, 'lomar', 'vladislav.zholudz@gmail.com', '$2y$10$OKt.ox2DK9fyfpQYQi1WUefV5H3G3DTAI.E4z/0yMa1UlEUIDZBd.', '2026-12-11 01:42:45');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_plant` (`id_plant`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `plant`
--
ALTER TABLE `plant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_category` (`id_category`);

--
-- Индексы таблицы `plant_category`
--
ALTER TABLE `plant_category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `plant`
--
ALTER TABLE `plant`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT для таблицы `plant_category`
--
ALTER TABLE `plant_category`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`id_plant`) REFERENCES `plant` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comment_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `plant`
--
ALTER TABLE `plant`
  ADD CONSTRAINT `plant_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `plant_category` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
