-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql309.infinityfree.com
-- Generation Time: Nov 28, 2024 at 06:54 PM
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
(23, 2, 'Ruben', 'in les', '2024-10-25 13:19:03'),
(24, 2, 'Ruben', 'in les', '2024-10-25 13:19:22'),
(25, 2, 'ruben', 'wow so informational', '2024-11-11 13:28:58'),
(22, 2, 'ruben', 'z', '2024-10-25 06:38:35'),
(21, 2, 'Ruben Moons', 'This comment was sent from a phone', '2024-10-24 21:19:30'),
(20, 2, 'Ruben Moons', 'Test comment', '2024-10-24 18:57:26');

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
(8, 'How to choose your first pet', 'Matti Lehtinen', 'Choosing your first pet is a huge decision that will change your life for the coming years.<br> So, how do you decide which pet is right for you? Before making this decision, we need <br>to take a few things into consideration.<br><br>\r\n\r\nFirst, consider your living situation. Larger pets, such as dogs, need a lot of space and <br>regular exercise. So if you live in a small apartment, without a garden, a dog, especially<br> a large one, might not be the best option. According to the UK government, the smaller<br> the pet, the easier they adapt to small spaces, think of hamsters, fish, or even cats<br>\r\n (UK Government, 2023). You don’t want your pet to get stressed out due to lack of space.<br><br>\r\n\r\nNext, you want to make sure taking care of your pet can fit into your daily schedule. <br>Again, dogs will need a lot of exercise, so you will have to take them for walks multiple<br> times a day. On the other hand, the United Veterinary Center reports that there are<br> tons of pets that are relatively low-maintenance, as they can entertain themselves,<br>\r\n but still make for very lovely companions. For example cats, rabbits, or fish are a lot<br> more independent and won’t need as much companionship as dogs do <br>\r\n(United Veterinary Center).<br><br>\r\n\r\nApart from that, you will also have to think about the cost. Owning a pet comes with<br> both initial costs and ongoing expenses, like food, vets, toys, etc. According to <br>Anticruelty.org, owning a large dog, for example, can cost upwards of $2000 a year,<br> which is not a small sum. On the other hand, small pets like rodents or birds will require<br> lower upkeep, but still do need several hundreds of dollars a year. (Anticruelty.org)<br><br>\r\n\r\nFinally, do not underestimate the emotional responsibility of owning a pet. Pets, <br>especially those that form strong bonds with humans, like dogs, need emotional care.<br>\r\nIf you’re seeking a true companion, adopting a dog or a cat might be the most fulfilling.<br>\r\nHowever, if you’re looking for something more low-key, you could consider reptiles or fish. <br><br>\r\n\r\nIn conclusion, choosing your pet needs to be a well-considered decision, and not just an<br>\r\nimpulse purchase. It isn’t just about excitement, but also about a lot of responsibility<br> for you as a pet owner.<br><br>\r\n<b>Sources:</b><br>\r\n\r\nUK Government: <br>\r\nhttps://www.gov.uk/caring-for-pets <br><br>\r\n\r\nUnited Veterinary Center: <br>\r\nhttps://www.unitedveterinarycenter.com/easiest-animals-care/ <br><br>\r\n\r\nAnticruelty.org: <br>\r\nhttps://anticruelty.org/pet-library/estimated-annual-cost-owning-pet <br><br>'),
(9, 'Keeping Your Pup Active and Happy\r\n', 'Ashley Vaneynde', 'Dogs need the right amount of exercise and movement each day, but knowing when they have had too much or too little can be hard. If you have one or more pet dogs, they probably get most of this action from going on walks. Walks are great because they have a lot of functions that are done at the same time: being outside and active, taking toilet breaks, and possibly socializing with other dogs. But how often should you take out your dog and for how long? There are a lot of factors that need to be accounted for.<br/><br/><b>Age</b><br/>Possibly one of the biggest factors in determining how much movement your pet needs is its age. Puppy’s and younger dogs have a lot of energy and should more frequently go on walks. But you do have to keep in mind that they most likely aren’t fully developed yet and that you need to be careful you don’t overstress their younger bones. On the other hand, although older dogs might show the same kind of enthusiasm and energy, they probably don’t have the physical strength to go on longer walks due to a disease or just from old age. For both extremes try to limit your walking time to around 15 to 30 minutes.<br/>The best part of your dog’s lifetime for longer walks or even hikes is in their early to middle-age, when they are physically most fit. In this case it shouldn’t be a problem to go on trips from 30 to 60 minutes.<br/><br/><b>Breed</b><br/>The breed of your dog is another important factor. Dogs that were bred to be working all day will need more exercise than ones bred for companionship. But even within the same breed your dog might have specific preferences for how active they want to be. For this reason I recommend that you really understand what your dog was initially selected to do and also notice the ways it might deviate from this notion.<br/><br/><b>Other Factors</b><br/>Some other things that can influence how much exercise your dog needs include the following:<br/>If the weather is outside any range your dog is used to, it is a good idea to reduce how much you go outside with it. Make sure that it isn’t too cold, hot or that it isn\\\'t raining too heavily.<br/>The fitness of your dog, and consequently how much action it needs, is dependent on past activities. It is something that is built up over time.<br/>Also consider other forms of exercise that aren’t walking. You can let your companion go swimming, play, or even do agility courses.<br/><br/><b>Sources</b><br/>1. Snider, J. (n.d.) How many times a day should you walk your dogs? [Answer]. Quora. https://www.quora.com/How-many-times-should-I-walk-my-dog-everydayHow <br/>2. Often Should You Walk Your Dog? (2023, February 9). Www.petmd.com. https://www.petmd.com/dog/general-health/how-often-should-you-walk-your-dog<br/>3. Pdsa. (n.d.). How much exercise does your dog need? Www.pdsa.org.uk. https://www.pdsa.org.uk/pet-help-and-advice/looking-after-your-pet/puppies-dogs/how-much-exercise-does-your-dog-need'),
(10, 'A Better Diet for your Cat', 'Ashley Vaneynde', 'The most popular source of nutrition for domestic cats is from commercial foods that are specifically made for pets. These premade foods are nice since they require no to little extra effort at home and are relatively inexpensive. This doesn’t mean they are the best option for your feline companion however.<br/><br/><b>Problems with Commercial Food</b><br/>Commercial cat food, especially those bought in the grocery store, is often made with lower quality ingredients. Consisting of scraps of meat that aren’t fit for humans, too many sugars, flavorings that might be addictive, and other chemicals such as preservatives. Though most of these ingredients aren’t immediately harmful, over time they can cause issues for your cat. Your cat can get certain illnesses and specifically bladder and kidney issues occur commonly caused by kibble that is too dry. Another thing to consider is that these mass produced commercial products are not with the love and respect your pets deserve.[1]<br/>Another big problem with of-the-shelve foods is that they contain way too many grains. Cats in nature only eat about 1-2% of grains in their diets but these foods often contain way more, making up sometimes as much as half their calories. Although grains are actually beneficial for the cat, in these amounts and due to them being of the wrong variety they aren’t recommended. If you are sticking to commercial food, it is recommended that these only make up about 10% of your pet’s daily food intake.[2]<br/><br/><b>Solutions</b><br/>There are several alternatives to commercial foods that can act to supplement or even replace your kitten’s menu. <br/>The most popular option is that of a ‘raw food diet’. This entails that we will replicate our pet’s diet before it was domesticated. For cats this means raw eggs and meat, certain vegetables, and supplements. This is a great option if you can get the meat from a clean place as raw meat can contain harmful bacteria like E coli and salmonella.<br/>Another option is to feed your cat homemade meals specifically tailored to it. There are a lot of recipes available online. Since this way the meat gets cooked, there is no risk of bacteria.<br/>If your cat is diabetic or has an allergy to wheat or other grains, you could also opt for a grain-free diet.[3]<br/><br/><b>Sources</b><br/>1. Basko, I. (n.d.). The Truth About Commercial Cat Food [Review of The Truth About Commercial Cat Food]. Dr. Basko. Retrieved October 24, 2024, from https://www.drbasko.com/portfolio-items/truth-commercial-cat-food/<br/>2. Bayne, E. (2024, June 13). Can Cats Eat Grains? [Review of Can Cats Eat Grains?]. Wag! https://wagwalking.com/wellness/can-cats-eat-grains<br/>3. Bradford, S. (2023, April 28). What are Some Alternatives to Commercial Pet Food for Cats and Dogs [Review of What are Some Alternatives to Commercial Pet Food for Cats and Dogs]. Pettable. https://pettable.com/blog/alternative-to-pet-food'),
(11, 'A Reptile Could be Your Next Pet', 'Ashley Vaneynde', 'Reptiles are a cool but niche choice for a pet, making it so that not many people know how to properly care for them or what to really expect from them. In this article we will go over what options you have for reptiles and whether a reptile fits in your lifestyle.\r\n<br/><br/><b>Types of Reptiles</b>\r\n<br/>Reptiles are some of the oldest species still alive today and there are four types, each with their own unique traits, that you can own and care for.\r\n<br/>First there are geckos. Geckos are the most popular option. There are a lot of different kinds of geckos since they can vary a lot in size and color. They can stick to walls and make chirping noises. They are possibly the cutest ones out of the bunch.\r\n<br/>Next are lizards. They are a sort of bigger, dryer cousin of geckos that are more tame in comparison. Here you have the choice between skins, chameleons, uromastyxs and bearded dragons.\r\n<br/>Thirdly there are snakes. These are commonly known as vicious predators in the wild, and although you can definitely get one of those as a pet in some places, there are also smaller and friendlier snakes that are more likely to be allowed as pets in your area. Snakes are carnivores and eat things like insects, fish, birds, and small mammals like mice.\r\n<br/>And finally we have turtles. These are a type of animal that you might not initially think of as reptiles but they most certainly are. They are mostly vegetarian and live a very relaxed lifestyle. Depending on which sort you get, they could also like water a lot.[1]\r\n<br/><br/><b>Does a Reptile Fit your Lifestyle?</b>\r\n<br/>Reptiles generally require less effort to care for. They don’t need to go on walks or any other kinds of exercise. Some types even only eat once per week. However, you do need a certain set of skills. You need to be very good at noticing when something has gone wrong with their diet, health, and habitat. Meaning it is very hard for other people to care for it. You can go on shorter breaks due to their lower upkeep, but it can be impractical or even dangerous to go on longer ones since you can’t rely on relatives to care for them like you would with a dog or cat.\r\n<br/>Reptiles also have a bunch of special needs. All of them are cold blooded and used to warmer and wetter climates. You will have to provide them with a special habitat that is climate controlled. These climate controlled tanks also need the right environment for your reptilian friend to thrive. Some need water, whilst others need trees they can climb. Another important aspect to consider is that they can not be cuddled like more traditional pets. They should be observed and almost never taken out of their tank since doing so means them leaving their preferred environment which can induce stress. You also need to make sure you give them the right diet. A lot of foods some species require aren’t easily found in pet stores.[2]\r\n<br/><br/><b>Sources</b>\r\n<br/>1. 4 Types of Reptiles to Enjoy as Pets. (2022). Zillarules.com. https://www.zillarules.com/articles/types-of-reptiles\r\n<br/>2. Selecting a pet reptile. (n.d.). American Veterinary Medical Association. https://www.avma.org/resources/pet-owners/petcare/selecting-pet-reptile\r\n<br/>3. Tansley, L. (2021). What Reptiles Make Good Pets: 6 Top Choices for Beginners. Reptile Centre. https://www.reptilecentre.com/blogs/reptile-blog/what-reptiles-make-good-pets');

-- --------------------------------------------------------

--
-- Table structure for table `forum_comments`
--

CREATE TABLE `forum_comments` (
  `comment_id` int(11) NOT NULL,
  `forum_post_id` int(11) DEFAULT NULL COMMENT 'forum_post_id(forum_post)',
  `commenter_name` varchar(200) NOT NULL,
  `comment_content` text NOT NULL,
  `comment_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forum_comments`
--

INSERT INTO `forum_comments` (`comment_id`, `forum_post_id`, `commenter_name`, `comment_content`, `comment_date`) VALUES
(5, 1, 'first comment', 'wow so nice', '2024-11-28 23:53:15');

-- --------------------------------------------------------

--
-- Table structure for table `forum_post`
--

CREATE TABLE `forum_post` (
  `forum_post_id` int(11) NOT NULL,
  `forum_post_title` varchar(75) NOT NULL,
  `forum_post_pet` varchar(50) DEFAULT 'Not specified' COMMENT 'the specific pet the post is about',
  `forum_post_poster` varchar(75) DEFAULT 'Anonymous',
  `forum_post_content` varchar(5000) NOT NULL,
  `post_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='No links with accounts to keep it simple';

--
-- Dumping data for table `forum_post`
--

INSERT INTO `forum_post` (`forum_post_id`, `forum_post_title`, `forum_post_pet`, `forum_post_poster`, `forum_post_content`, `post_date`) VALUES
(1, 'ruben hiuer', 'Canis lupus familiaris', 'test1', 'test123', '2024-11-27 05:50:08'),
(2, 'timestamp', 'Canis lupus familiaris', 'ruben', 'testtest 26/11/2024 22:51', '2024-11-27 05:51:39');

-- --------------------------------------------------------

--
-- Table structure for table `pet_care_guides`
--

CREATE TABLE `pet_care_guides` (
  `id` int(11) NOT NULL,
  `name` varchar(75) NOT NULL,
  `scientific_name` varchar(200) NOT NULL,
  `banner_img` varchar(50) NOT NULL,
  `pet_img` varchar(50) NOT NULL,
  `category` varchar(25) NOT NULL,
  `size` varchar(35) NOT NULL,
  `lifespan` varchar(20) NOT NULL,
  `activity_level` varchar(150) NOT NULL COMMENT 'Low, Medium, High :uitleg (needs 1-2 hours of daily excercise)',
  `origin` varchar(25) DEFAULT NULL COMMENT 'country',
  `care_level` varchar(200) NOT NULL COMMENT 'Beginner, Intermediate, Advanced: uitleg (requires training and socialization)',
  `temperature&humidity_range` varchar(240) DEFAULT NULL COMMENT 'vb: Comfortable at 59–77°F (15–25°C) indoors with a Moderate humidity (40–60%)',
  `description` text DEFAULT NULL COMMENT 'paragraph (beetje meer uitleg en origin story)',
  `diet` text DEFAULT NULL COMMENT 'paragraph (What it eats)',
  `how_to_care` text DEFAULT NULL COMMENT 'paragraph (how to train, groom, excercise etc)'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_care_guides`
--

INSERT INTO `pet_care_guides` (`id`, `name`, `scientific_name`, `banner_img`, `pet_img`, `category`, `size`, `lifespan`, `activity_level`, `origin`, `care_level`, `temperature&humidity_range`, `description`, `diet`, `how_to_care`) VALUES
(1, 'German Shepherd', 'Canis lupus familiaris', 'BANNER_Canis_lupus_familiaris.jpg', 'Canis_lupus_familiaris.jpg', 'Dogs', '55-65cm (22-26 inches)', '17 - 20 years', 'High; needs 1–2 hours of daily exercise', 'Germany', 'Intermediate; requires training and socialization', 'Comfortable at 59–77°F (15–25°C) indoors and Moderate humidity (40–60%)', ' German Shepherds originated in Germany during the late 19th century. Known for their intelligence, they have been popular as working dogs in police and military roles. Fun fact: The breed\'s popularity skyrocketed after the success of the movie *Rin Tin Tin*.', 'German Shepherds require a balanced diet of high-quality protein, fats, and carbohydrates. Avoid giving them chocolate, onions, or grapes as these can be toxic. Puppies should eat 3–4 small meals a day, while adults can have 1–2 larger meals.', 'Groom your German Shepherd weekly to maintain their coat and reduce shedding. Regular exercise, such as daily walks or playtime, is essential. Start training early to establish good behavior and consider socialization with other pets and humans.');

-- --------------------------------------------------------

--
-- Table structure for table `pet_category`
--

CREATE TABLE `pet_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(150) NOT NULL,
  `category_description` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_category`
--

INSERT INTO `pet_category` (`category_id`, `category_name`, `category_description`) VALUES
(1, 'Dogs', 'Loyal companions who need special care and attention'),
(2, 'Cats', 'Independent and affectionate friends'),
(3, 'Birds', 'Feathered friends who brighten our days');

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
-- Indexes for table `forum_comments`
--
ALTER TABLE `forum_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `forum_post_id` (`forum_post_id`);

--
-- Indexes for table `forum_post`
--
ALTER TABLE `forum_post`
  ADD PRIMARY KEY (`forum_post_id`);

--
-- Indexes for table `pet_care_guides`
--
ALTER TABLE `pet_care_guides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pet_category`
--
ALTER TABLE `pet_category`
  ADD PRIMARY KEY (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `blog_entry`
--
ALTER TABLE `blog_entry`
  MODIFY `blog_entry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `forum_comments`
--
ALTER TABLE `forum_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `forum_post`
--
ALTER TABLE `forum_post`
  MODIFY `forum_post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pet_care_guides`
--
ALTER TABLE `pet_care_guides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pet_category`
--
ALTER TABLE `pet_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
