<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1st
        Book::factory()->create(
            [
                'Book_name' => 'The Great Gatsby',
                'slug'=> 'the-great-gatsby',
                'Author_name' => 'F. Scott Fitzgerald',
                'description' => 'A classic novel set in the Roaring Twenties, exploring themes of wealth, love, and the American Dream through the mysterious Jay Gatsby.',
                'detail' => 'This is the definitive "American Dream" novel. Fitzgerald’s prose is poetic and haunting, capturing the decadence of the 1920s. The brilliance of the book lies in Nick Carraway’s narration—he is both enchanted and repelled by Gatsby’s pursuit of the past. It’s a short read, but every sentence feels weighted with meaning about class and the impossibility of repeating history.',
                'price' => 150,
            ]

        );
        // 2nd
        Book::factory()->create(
            [
                'Book_name' => '1984',
                'Author_name' => 'George Orwell',
                'description' => 'A dystopian social science fiction novel and cautionary tale about the dangers of totalitarianism, surveillance, and repressive regimentation.',
                'detail' => 'Orwell didnt just write a book; he created a vocabulary for tyranny (Big Brother, Thoughtcrime, Doublethink). It is a harrowing look at how language and history can be manipulated to control the human spirit. While written in 1948, its exploration of surveillance and "post-truth" politics feels more relevant in the 2020s than ever before.',
                'price' => 120,
            ]

        );
        // 3rd
        Book::factory()->create(
            [
                'Book_name' => 'The Hobbit',
                'Author_name' => 'J.R.R. Tolkien',
                'description' => 'Follow the quest of home-loving hobbit Bilbo Baggins to win a share of the treasure guarded by Smaug the dragon.',
                'detail' => 'Unlike the denser Lord of the Rings, The Hobbit is a masterclass in pacing and charm. Bilbo Baggins is the perfect "everyman" hero—reluctant, fond of breakfast, and forced into bravery. It’s a wonderful entry point into high fantasy that balances lighthearted humor with moments of genuine peril and dragon-sized wonder.',
                'price' => 820,
            ]

        );
        // 4th
        Book::factory()->create(
            [
                'Book_name' => 'To Kill a Mockingbird',
                'Author_name' => 'Harper Lee',
                'description' => 'A gripping, soul-shattering, and wholly remarkable tale of coming-of-age in a South poisoned by virulent prejudice.',
                'detail' => 'Through Scout Finch, Harper Lee tackles the heavy subjects of racial injustice and the loss of innocence in the American South. Atticus Finch remains one of literature’s most enduring symbols of integrity. The book succeeds because it doesnt just lecture; it makes you feel the weight of every moral choice made by the characters.',
                'price' => 718,
            ]

        );
        // 5th
        Book::factory()->create(
            [
                'Book_name' => 'The Alchemist',
                'Author_name' => 'Paulo Coelho',
                'description' => 'An allegorical novel that follows a young Andalusian shepherd in his journey to the pyramids of Egypt, after having a recurring dream of finding a treasure there.',
                'detail' => 'It’s a story about listening to your heart and following your "Personal Legend." It reads like a dream or a folk tale, and for anyone standing at a crossroads in life, it offers a refreshing dose of optimism and courage.',
                'price' => 514,
            ]

        );
        // 6th
        Book::factory()->create(
            [
                'Book_name' => 'Atomic Habits',
                'Author_name' => 'James Clear',
                'description' => 'An extremely practical guide on how to transform your life by making small changes every day that lead to massive results.',
                'detail' => 'Most self-help books are fluff, but Clear focuses on the systems rather than the goals. The core concept—that getting 1% better every day leads to massive compounding results—is life-changing. It’s written with zero ego and focuses on the biology and psychology of why we do what we do.',
                'price' => 925,
            ]
        );
        // 7th
        Book::factory()->create(
            [
                'Book_name' => 'Brave New World',
                'Author_name' => 'Aldous Huxley',
                'description' => 'A visionary novel of a futuristic society that is governed by efficiency and science, but at the cost of individual freedom.',
                'detail' => 'if 1984 is about control through pain, Brave New World is about control through pleasure and distraction. Huxley’s vision of a society medicated into passivity is terrifying because it looks a lot like our modern world of endless entertainment. It’s a brilliant, cynical look at what happens when humanity sacrifices truth for comfort.',
                'price' => 116,
            ]

        );
        // 8th
        Book::factory()->create(
            [
                'Book_name' => 'The Da Vinci Code',
                'Author_name' => 'Dan Brown',
                'description' => 'A high-paced thriller involving a murder in the Louvre Museum and a trail of clues found in the works of Leonardo da Vinci.',
                'detail' => 'While purists might critize the prose, few authors can match Brown’s ability to keep a reader turning pages. It’s a whirlwind of symbology, religious history, and secret societies. It’s the ultimate "popcorn" book—fast-paced, controversial, and designed to make you question everything you see in a museum.',
                'price' => 819,
            ]

        );
        // 9th
        Book::factory()->create(
            [
                'Book_name' => 'Pride and Prejudice',
                'Author_name' => 'Jane Austen',
                'description' => 'A romantic novel of manners that charts the emotional development of protagonist Elizabeth Bennet, who learns the error of making hasty judgments.',
                'detail' => 'Austen was the queen of the "social burn." Beyond the romance between Elizabeth Bennet and Mr. Darcy, the book is a hilarious and biting critique of the British class system and the marriage market. Elizabeth is a timeless protagonist—intelligent, stubborn, and wonderfully flawed.',
                'price' => 100,
            ]

        );
        // 10th
        Book::factory()->create(
            [
                'Book_name' => 'The Catcher in the Rye',
                'Author_name' => 'J.D. Salinger',
                'description' => 'A story about the challenges of adolescence and the feelings of isolation experienced by the main character, Holden Caulfield.',
                'detail' => 'Holden Caulfield is the original "rebel without a cause." His disdain for "phonies" resonates with almost everyone who has ever felt like an outsider. Salinger captures the confusing transition from childhood to adulthood with a voice that is cynical, funny, and deeply sad all at once.',
                'price' => 513,
            ]
        );

    }
}
