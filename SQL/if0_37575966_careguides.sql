-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql309.byetcluster.com
-- Generation Time: Oct 24, 2024 at 01:27 PM
-- Server version: 10.6.19-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_37575966_careguides`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `comment_id` int(11) NOT NULL,
  `blog_entry_id` int(11) DEFAULT NULL COMMENT 'blog_entry_id(blog_entry)\r\n',
  `commenter_name` varchar(255) NOT NULL,
  `comment_content` text NOT NULL,
  `comment_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`comment_id`, `blog_entry_id`, `commenter_name`, `comment_content`, `comment_date`) VALUES
(1, 1, 'rubentestcomment', 'zeer lekkere piemel tschonje tschonje', '2024-10-22 20:53:46'),
(2, 1, 'i should prob but a lower limit to this shouldn\'t I? test treste test test test', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus sagittis diam eu odio congue bibendum. Aliquam lorem nulla, aliquam ut consectetur quis, dapibus at nulla. Nulla ac nunc luctus, consectetur est et, tempus ex. Suspendisse nec libero in justo bibendum vestibulum id at quam. Quisque facilisis tristique commodo. Curabitur dui libero, lobortis sed imperdiet non, volutpat id lacus. Ut', '2024-10-23 13:49:24'),
(3, 1, 'test123', 'testestest', '2024-10-23 14:31:51'),
(5, 2, 'test blog 2', 'testest', '2024-10-23 20:29:30'),
(6, 2, 'test blog 2', 'testest', '2024-10-23 20:30:52'),
(10, 2, 'test blog 2', 'testest', '2024-10-23 20:38:04'),
(11, 3, 'ruben tesyt', 'test', '2024-10-23 20:39:24'),
(13, 3, 'ruben tesyt', 'test', '2024-10-23 20:40:39'),
(14, 2, 'Jonas Christieans', 'Wow! This websites userface looks incredible! I would hire this guy to make every single website Id ever need!', '2024-10-24 16:18:35'),
(15, 2, 'time test', 'timer test time zone', '2024-10-24 16:22:52'),
(16, 2, 'time test', 'timer test time zone', '2024-10-24 16:24:08'),
(17, 2, 'test', 'test', '2024-10-24 16:24:14'),
(18, 2, 'test', 'test', '2024-10-24 16:26:29'),
(19, 2, 'heyy ', 'hello strasks alle comments verwijderen best', '2024-10-24 16:26:51');

-- --------------------------------------------------------

--
-- Table structure for table `blog_entry`
--

CREATE TABLE `blog_entry` (
  `blog_entry_id` int(11) NOT NULL,
  `blog_entry_title` varchar(255) NOT NULL,
  `blog_entry_author` varchar(100) NOT NULL COMMENT 'REQUIRED, for grades',
  `blog_entry_content` varchar(10000) NOT NULL COMMENT 'the blog itself'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='The blog that other team members need to be able to post to';

--
-- Dumping data for table `blog_entry`
--

INSERT INTO `blog_entry` (`blog_entry_id`, `blog_entry_title`, `blog_entry_author`, `blog_entry_content`) VALUES
(2, 'Sick pets what to do', 'Ruben Moons', 'You might be questioning what you should <b>actually</b> do when your pet is sick. <br> <br>\r\n<b>When is my pet sick?</b> <br>\r\nFirst off you might not know when your pet is sick. Some more obvious signs are a lot of sneezing, weird texture to their stool, and if they throw up their food. <br> Of course, these are not the only possible symptoms and there might not be as obvious signs. <br> For example, your pet starts sleeping more and always seems to be more tired than usual. (Bowman Veterinary Hospital, 2022) <br> <br>\r\n\r\n<b>What to do?</b> <br>\r\nTry not to panic, this won\'t solve anything. Also try to avoid diagnosing your pet using the internet, looking information up on the internet can be very helpful but don\'t blindly trust it. <br> I will always recommend visiting a vet or calling a vet if you are not sure your pet is actually sick.(Alyssa Sparacino, 2023) <br> Depending on the vet calling could be free. Wrap your pet in a warm blanket give it lots of water to drink and drive to the vet. <br> <br>\r\n\r\n<b>What after?</b> <br>\r\nAlways ask the vet what to do after the visit since you will need to care for your pet with more caution than usual and you might need to change its diet and routine.(Argus Institute, 2020) <br> <br>\r\n\r\nTake good care of your pets :) <br> <br>\r\n\r\nSources: <br>\r\n<ol>\r\n<li>\r\nBowman Veterinary Hospital (2022), Top 10 signs your dog may be sick. <br>\r\n<a href=\"https://www.bowmanvet.com/blog/top-10-signs-your-dog-may-be-sick-and-what-you-can-do/\">https://www.bowmanvet.com/blog/top-10-signs-your-dog-may-be-sick-and-what-you-can-do/ </a>  <br>\r\n</li>\r\n<li>\r\nAlyssa Sparacino (2023), What To Do When Your Dog Is Sick, According to Vets.  <br>\r\n<a href=\"https://be.chewy.com/what-to-do-when-dog-is-sick/\">https://be.chewy.com/what-to-do-when-dog-is-sick/ </a> <br>\r\n</li>\r\n<li>\r\nArgus Institute (2020), How to cope when your pet is ill.  <br>\r\n<a href=\"https://vetmedbiosci.colostate.edu/vth/animal-health/how-to-cope-when-your-pet-is-ill/\">https://vetmedbiosci.colostate.edu/vth/animal-health/how-to-cope-when-your-pet-is-ill/ </a>\r\n</li>\r\n</ol>\r\n\r\n'),
(3, 'Adoption centers overpopulation', 'Ruben Moons', 'Adoption centers are in danger and in desperate need of a savior. <br><br>\r\n\r\n<b>The problems</b><br>\r\nAdoption centers are having a huge overpopulation problem at the moment.<br>\r\nOne big cause of overpopulation is uncontrolled breeding because many animals, especially cats and dogs, are bred without regulation, leading to more animals than homes. Also, unfortunately, many pets get abandoned when they don\'t meet their owner\'s tastes.<br><br>\r\n\r\nMoney issues are one of the leading causes of adoption centers closing down. <br>\r\nSince adoption centers rely a lot on public donations and fundraiser for their income they are sometimes forced to make the adoption fee higher which leads to less adoptions and then again overpopulation. (Matt Salter, 2018)<br><br>\r\n\r\n<b>The consequences</b><br>\r\nBecause of these overpopulated shelters, the pets tend to have inadequate care through the strain of resources.<br>\r\nSome shelters are thereby even sometimes forced to resort to euthanasia to control the numbers, which is a controversial and emotional issue. (Julie Castle, 2024)<br><br>\r\n\r\n<b>The solutions</b><br>\r\nEducating and teaching the public about responsible pet ownership can reduce abandonment and overpopulation in the long term. We can also run adoption campaigns to raise awareness and offer affordable services and encourage people to adopt from shelters rather than buy from breeders. (ASPCA, 2024)<br><br>\r\n\r\nLastly, I wish the call for action and encourage a reader to adopt or support their local shelters through donations or volunteering.<br><br>\r\n\r\nSources:<br>\r\n<ol>\r\n<li>\r\nAmerican Society for the Prevention of Cruelty to Animals (ASPCA). (n.d.). ways to give.  <br>\r\n<a href=\"https://www.aspca.org/ways-to-give\">https://www.aspca.org/ways-to-give</a>  <br>\r\n</li>\r\n<li>\r\nMatt Salter (2018). Animal Shelter Funding.  <br>\r\n<a href=\"https://www.lovetoknow.com/life/lifestyle/animal-shelter-funding\">https://www.lovetoknow.com/life/lifestyle/animal-shelter-funding</a>  <br>\r\n</li>\r\n<li>\r\nJulie Castle. (2024). Killing in shelters would end if 6% more people adopted.  <br>\r\n<a href=\"https://bestfriends.org/stories/julie-castle-blog/killing-shelters-would-end-if-6-percent-more-people-adopted\">https://bestfriends.org/stories/julie-castle-blog/killing-shelters-would-end-if-6-percent-more-people-adopted</a>  <br>\r\n</li>\r\n</ol>\r\n'),
(4, 'Maintaining pets', 'Ruben Moons', 'Maintaining pets is not an easy task. There are a lot of different factors that go into it, such as knowing its diet, training it, making sure it gets enough exercise, etc. <br>\r\nAnd on top of that, every pet is different regarding how much attention one should give it. (Ross University, 2023) <br>\r\nDogs need a lot of attention by nature as they are a very social species which can be traced down to their evolutionary background. (The Guardian, 2017) Cats on the other hand require much less by nature they are very independent and lack the need for as much physical exercise as dogs.(Beatrice Gitau, 2015) <br>\r\nRodents are generally considered low-maintenance pets but do require some social attention to stay happy and healthy.  <br>\r\nThese are just some of the basic things, the so-called bare minimum. Although not for everyone, if one can learn to love with these obligations pets can go on to become a key part of one’s life. <br>\r\nThey give joy and uplift pet owners and are just delightful to be around when well-behaved. <br> <br>\r\n\r\nSources:  <br>\r\n\r\n<ol>\r\n<li>\r\nRoss University, (2023), Guide For Taking Care of Pets.  <br>\r\n<a href=\"https://veterinary.rossu.edu/about/blog/guide-for-taking-care-of-animals\">https://veterinary.rossu.edu/about/blog/guide-for-taking-care-of-animals</a>  <br>\r\n</li>\r\n<li>\r\nThe Guardian, (2017), Cats vs dogs: in terms of evolution, are we barking up the wrong tree?  <br>\r\n<a href=\"https://www.theguardian.com/science/2017/jul/26/cats-vs-dogs-in-terms-of-evolution-are-we-barking-up-the-wrong-tree\">https://www.theguardian.com/science/2017/jul/26/cats-vs-dogs-in-terms-of-evolution-are-we-barking-up-the-wrong-tree</a>  <br>\r\n</li>\r\n<li>\r\nBeatrice Gitau, (2015), Why cats are more independent than dogs  <br>\r\n<a href=\"https://www.csmonitor.com/Science/2015/0904/Why-cats-are-more-independent-than-dogs#:~:text=Cats%20do%20not%20need%20their,according%20to%20a%20new%20study.&text=Cats%20seem%20to%20be%20less,dogs%2C%20a%20new%20study%20suggests.&text=As%20many%20cat%20owners%20know,handle%20being%20on%20their%20own.\">https://www.csmonitor.com/Science/2015/0904/Why-cats-are-more-independent-than-dogs</a>  <br>\r\n</li>\r\n</ol>\r\n'),
(6, 'The problem of pet abandonment', 'Matti Lehtinen', 'Overpopulation in pet adoption centers has become a growing issue, leading to<br> cramped and stressful conditions for animals. This crisis is mainly caused by<br> irresponsible pet owners, including unchecked breeding and owners giving up their pets<br> due to lifestyle changes. The issue isn’t just about the amount of animals in the <br> adoption centers, it’s about the wellbeing of these animals that’s often overlooked, <br> because there are just too many of them.<br> <br> \r\n\r\nAccording to Esdaw-eu, over 100 million dogs and cats are abandoned each year in <br>Europe, with only a fraction finding new homes (Esdaw-eu, 2023). This overpopulation <br>leads to stress for the animals and puts a huge burden on the adoption centers that are <br>supposed to take them in. It’s almost depressing to think that many of these pets are <br>surrendered due to solvable issues like behavioral problems or minor health concerns.<br><br>\r\n\r\nOne key solution is spaying and neutering your pets if you don’t have any intention of <br>controlled breeding. Four-Paws reports that for example the spaying/neutering <br>program in Sofia, capital of Bulgaria, has reduced the number of abandoned animals <br>from 11 thousand, all the way down to “only” 3.6 thousand animals back in 2018 <br>\r\n(Four-Paws, 2024).<br><br>\r\n\r\nLuckily, the European Parliament has recognized the need for better laws on stray <br>animal population control. They are pushing for mandatory registration of pets, which <br>would also help reduce the number of stray animals and improve the responsibility of<br> the pet owners themselves. Apart from this, they also support a ton of educational <br>campaigns to raise awareness about responsible pet ownership <br>\r\n(European Parliament, 2020).<br><br>\r\n\r\nPets should not just be seen as our possessions, but rather as lifelong companions that <br>deserve care, respect, and responsibility. Adopting an animal should not be an impulse <br>decision, but something you put thought and commitment into, so they don’t end up <br>like so many of the other abandoned animals.<br><br>\r\n\r\n<b>Sources:</b><br>\r\nEsdaw-eu: <br>\r\nhttps://www.esdaw-eu.eu/the-stray-dogs-in-europe.html <br><br>\r\n\r\nFour-Paws: <br>\r\nhttps://www.four-paws.org/our-stories/press-releases/august-2024/stray-dogs-are-one-of-europes-most-pressing-animal-welfare-issues <br><br>\r\n\r\nEuropean Parliament: <br> https://www.europarl.europa.eu/thinktank/en/document/EPRS_BRI%282023%29747131 <br>'),
(7, 'Indoor or outdoor pets?', 'Matti Lehtinen', 'The question of whether to keep pets indoors or outdoors has been a subject of debate<br> for years. As someone who has always kept my pet rabbits indoors, I’d say I have <br>noticed the benefits of providing a controlled living space for your pet. For me, it’s not <br>just about convenience or comfort, but also the personal touch of the relationship with <br>your pet.<br><br>\r\n\r\nIndoor pets live longer and healthier lives because they are less exposed to all kinds of<br> dangers. For example, Banfield Pet Hospital believes that indoor cats live significantly <br>longer than outdoor cats, mostly because they avoid risks such as road traffic <br>\r\naccidents, fights with other animals, and diseases (Banfield Pet Hospital). This also <br>applies to other small animals, like rabbits, which are vulnerable to predators like<br> hawks, of which we got a bunch living right next to our backyard, or other animals if <br>\r\nleft outside unsupervised.<br><br>\r\n\r\nA commonly used argument for keeping your pets outdoors is that it gives them the <br> \"freedom\" to explore and behave more naturally. While it’s true that pets like cats or<br> rabbits enjoy being in nature, the outdoors is far from safe for a pet. According to <br>Catster, pets left outdoors are more likely to encounter dangerous parasites, such as <br>fleas and ticks, which are not only super annoying, but can even cause some serious <br>health problems (Catster, 2024).<br><br>\r\n\r\nAnother thing to look out for, is the environmental impact of pets that are left <br>outdoors. For example, outdoor cats are responsible for the deaths of millions of birds<br> and other small critters each year in Europe alone according to the Guardian. This has a <br>very negative effect on ecosystems, and contributes to the decline of certain bird <br>populations. By keeping pets indoors, we not only protect them, but also the nature <br>and wildlife in our neighborhoods (The Guardian, 2022).<br><br>\r\n\r\nFor me personally, keeping pets indoors has deepened my bond with them. Indoor pets<br> tend to be more sociable and form stronger relationships with their owners. <br>\r\nMy rabbits, for example, are part of my everyday life.They trust me, and show a lot of<br> affection. It’s also a huge stress relief to know that they’re safe from the<br>\r\nhawks outside, which unfortunately took some of my (outdoor) chickens years ago.<br><br>\r\n\r\nIn the end, the decision to keep pets indoors shows how we see our responsibilities<br>\r\nas pet owners. Our pets rely on us for their safety and happiness, and by offering them<br> a safe indoor environment, we give them a life full of protection and comfort.<br><br>\r\n\r\n<b>Sources:</b><br>\r\nBanfield Pet Hospital:<br>\r\nhttps://www.banfield.com/Wellness-at-banfield/kitten-hub/indoor-vs-outdoor-cats <br><br>\r\nCatster: <br>\r\nhttps://www.catster.com/cat-health-care/is-it-cruel-to-keep-cat-indoors/ <br><br>\r\nThe Guardian: <br>\r\nhttps://www.theguardian.com/environment/2022/aug/14/cats-kill-birds-wildlife-keep-indoors <br><br>'),
(8, 'How to choose your first pet', 'Matti Lehtinen', 'Choosing your first pet is a huge decision that will change your life for the coming years.<br> So, how do you decide which pet is right for you? Before making this decision, we need <br>to take a few things into consideration.<br><br>\r\n\r\nFirst, consider your living situation. Larger pets, such as dogs, need a lot of space and <br>regular exercise. So if you live in a small apartment, without a garden, a dog, especially<br> a large one, might not be the best option. According to the UK government, the smaller<br> the pet, the easier they adapt to small spaces, think of hamsters, fish, or even cats<br>\r\n (UK Government, 2023). You don’t want your pet to get stressed out due to lack of space.<br><br>\r\n\r\nNext, you want to make sure taking care of your pet can fit into your daily schedule. <br>Again, dogs will need a lot of exercise, so you will have to take them for walks multiple<br> times a day. On the other hand, the United Veterinary Center reports that there are<br> tons of pets that are relatively low-maintenance, as they can entertain themselves,<br>\r\n but still make for very lovely companions. For example cats, rabbits, or fish are a lot<br> more independent and won’t need as much companionship as dogs do <br>\r\n(United Veterinary Center).<br><br>\r\n\r\nApart from that, you will also have to think about the cost. Owning a pet comes with<br> both initial costs and ongoing expenses, like food, vets, toys, etc. According to <br>Anticruelty.org, owning a large dog, for example, can cost upwards of $2000 a year,<br> which is not a small sum. On the other hand, small pets like rodents or birds will require<br> lower upkeep, but still do need several hundreds of dollars a year. (Anticruelty.org)<br><br>\r\n\r\nFinally, do not underestimate the emotional responsibility of owning a pet. Pets, <br>especially those that form strong bonds with humans, like dogs, need emotional care.<br>\r\nIf you’re seeking a true companion, adopting a dog or a cat might be the most fulfilling.<br>\r\nHowever, if you’re looking for something more low-key, you could consider reptiles or fish. <br><br>\r\n\r\nIn conclusion, choosing your pet needs to be a well-considered decision, and not just an<br>\r\nimpulse purchase. It isn’t just about excitement, but also about a lot of responsibility<br> for you as a pet owner.<br><br>\r\n<b>Sources:</b><br>\r\n\r\nUK Government: <br>\r\nhttps://www.gov.uk/caring-for-pets <br><br>\r\n\r\nUnited Veterinary Center: <br>\r\nhttps://www.unitedveterinarycenter.com/easiest-animals-care/ <br><br>\r\n\r\nAnticruelty.org: <br>\r\nhttps://anticruelty.org/pet-library/estimated-annual-cost-owning-pet <br><br>');

-- --------------------------------------------------------

--
-- Table structure for table `forum_post`
--

CREATE TABLE `forum_post` (
  `forum_post_id` int(11) NOT NULL,
  `forum_post_title` varchar(75) NOT NULL,
  `forum_post_pet` varchar(50) DEFAULT 'Not specified' COMMENT 'the specific pet the post is about',
  `forum_post_poster` varchar(75) DEFAULT 'Anonymous',
  `forum_post_content` varchar(5000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='No links with accounts to keep it simple';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `blog_entry_id` (`blog_entry_id`);

--
-- Indexes for table `blog_entry`
--
ALTER TABLE `blog_entry`
  ADD PRIMARY KEY (`blog_entry_id`);

--
-- Indexes for table `forum_post`
--
ALTER TABLE `forum_post`
  ADD PRIMARY KEY (`forum_post_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `blog_entry`
--
ALTER TABLE `blog_entry`
  MODIFY `blog_entry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `forum_post`
--
ALTER TABLE `forum_post`
  MODIFY `forum_post_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
