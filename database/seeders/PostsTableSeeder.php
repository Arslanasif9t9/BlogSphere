<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostsTableSeeder extends Seeder
{
    public function run()
    {
        // Sample data arrays
        $categories = [1, 2, 3, 4, 5, 6]; // Assuming these are your category IDs
        $authors = [1, 2]; // Assuming you have at least 2 authors
        
        $postTitles = [
            // Technology Posts
            'The Future of Artificial Intelligence in Everyday Life',
            'Blockchain Technology: Beyond Cryptocurrency',
            '5G Networks: Revolutionizing Mobile Connectivity',
            'Cybersecurity Best Practices for Small Businesses',
            'The Rise of Quantum Computing',
            'Internet of Things: Smart Home Revolution',
            'Cloud Computing Trends in 2024',
            'Machine Learning Algorithms Explained',
            'Virtual Reality in Education',
            'The Impact of Big Data on Business Decisions',
            
            // Lifestyle Posts
            '10 Morning Habits of Highly Successful People',
            'Minimalist Living: Simplifying Your Life',
            'The Art of Mindful Meditation',
            'Digital Detox: Reconnecting with Reality',
            'Sustainable Living Practices for Urban Dwellers',
            'Work-Life Balance in the Digital Age',
            'The Power of Positive Thinking',
            'Creating a Productive Home Office',
            'Time Management Techniques That Actually Work',
            'Building Healthy Relationships in Modern Times',
            
            // Business Posts
            'Startup Success Stories: Lessons Learned',
            'Remote Work Culture: Challenges and Solutions',
            'Digital Marketing Strategies for 2024',
            'Leadership Skills for the Modern Workplace',
            'Financial Planning for Entrepreneurs',
            'The Gig Economy: Opportunities and Risks',
            'Corporate Social Responsibility Trends',
            'Innovation in Traditional Industries',
            'Building a Personal Brand Online',
            'Customer Retention Strategies That Work',
            
            // Food & Health Posts
            'Mediterranean Diet: Science-Backed Benefits',
            'Plant-Based Eating for Beginners',
            'Mental Health Awareness in the Workplace',
            'Fitness Routines for Busy Professionals',
            'Healthy Meal Prep Ideas',
            'Understanding Nutritional Labels',
            'The Gut-Brain Connection',
            'Yoga for Stress Relief',
            'Superfoods You Should Include in Your Diet',
            'Sleep Hygiene: Tips for Better Rest',
            
            // Travel Posts
            'Hidden Gems of Southeast Asia',
            'Sustainable Tourism Practices',
            'Budget Travel Tips for Europe',
            'Solo Travel Safety Guide',
            'Digital Nomad Destinations for 2024',
            'Cultural Etiquette Around the World',
            'Adventure Travel for Thrill Seekers',
            'Family-Friendly Vacation Ideas',
            'Travel Photography Tips',
            'Overcoming Travel Anxiety',
            
            // Personal Finance Posts
            'Investing for Beginners: Stock Market Basics',
            'Real Estate Investment Strategies',
            'Retirement Planning in Your 20s and 30s',
            'Debt Management and Elimination',
            'Cryptocurrency Investment Guide',
            'Passive Income Ideas for 2024',
            'Tax Saving Strategies for Freelancers',
            'Building an Emergency Fund',
            'Financial Literacy for Young Adults',
            'Wealth Building Principles',
            
            // Education Posts
            'Online Learning Platforms Comparison',
            'Lifelong Learning Benefits',
            'Career Change Strategies',
            'Skill Development for the Future Job Market',
            'Study Techniques That Improve Retention',
            'Adult Education Opportunities',
            'The Future of Higher Education',
            'Vocational Training vs College Degrees',
            'Learning New Languages: Tips and Tools',
            'Educational Technology Trends',
            
            // Entertainment Posts
            'Streaming Services Comparison 2024',
            'The Evolution of Video Games',
            'Book Recommendations for Personal Growth',
            'Movie Industry Trends Post-Pandemic',
            'Music Production for Beginners',
            'Podcasting Equipment Guide',
            'Social Media Content Creation Tips',
            'The Rise of Esports',
            'Virtual Concerts and Events',
            'Creative Writing Prompts for Inspiration',
            
            // Additional Technology
            'Web Development Frameworks Comparison',
            'Mobile App Development Trends',
            'Data Privacy in the Digital Age',
            'Open Source Software Benefits',
            'The Future of E-commerce',
            'Digital Payment Systems',
            'Smart City Technologies',
            'Robotics in Manufacturing',
            'Augmented Reality Applications',
            'Software Development Methodologies',
            
            // Additional Lifestyle
            'Home Organization Hacks',
            'DIY Home Improvement Projects',
            'Gardening Tips for Urban Spaces',
            'Pet Care Best Practices',
            'Fashion Trends for 2024',
            'Beauty Routines for Busy People',
            'Relationship Communication Skills',
            'Parenting in the Digital Age',
            'Community Building Activities',
            'Personal Development Books to Read'
        ];

        $featuredImages = [
            'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1547658719-da2b51169166?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&w=800',
            'https://images.unsplash.com/photo-1551836026-d5c088e495d4?ixlib=rb-4.0.3&w=800'
        ];

        $posts = [];
        $postCategories = [];

        for ($i = 0; $i < 100; $i++) {
            $title = $postTitles[$i];
            $slug = Str::slug($title);
            $categoryId = $categories[array_rand($categories)];
            $authorId = $authors[array_rand($authors)];
            $status = $i < 80 ? 'published' : 'draft'; // 80% published, 20% drafts
            $featuredImage = $featuredImages[array_rand($featuredImages)];
            
            // Create varied publication dates (spread over the last 6 months)
            $publishedAt = $status === 'published' 
                ? Carbon::now()->subDays(rand(1, 180)) 
                : null;

            $posts[] = [
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $this->generateExcerpt(),
                'content' => $this->generateContent($title),
                'featured_image' => $featuredImage,
                'status' => $status,
                'comment_status' => 'open',
                'post_type' => 'post',
                'views_count' => rand(100, 5000),
                'reading_time' => rand(3, 15),
                'meta_title' => $title . ' | BlogSphere',
                'meta_description' => $this->generateMetaDescription(),
                'published_at' => $publishedAt,
                'author_id' => $authorId,
                'created_at' => Carbon::now()->subDays(rand(1, 180)),
                'updated_at' => Carbon::now()->subDays(rand(0, 30)),
            ];

            // Store post-category relationship
            $postCategories[] = [
                'post_id' => $i + 1, // Assuming auto-increment starts from 1
                'category_id' => $categoryId,
                'is_primary' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert posts
        DB::table('posts')->insert($posts);

        // Insert post-category relationships
        DB::table('post_categories')->insert($postCategories);

        // Update category post counts
        $this->updateCategoryPostCounts();
    }

    private function generateExcerpt()
    {
        $excerpts = [
            'Discover the latest trends and insights in this comprehensive guide that will transform your understanding of this fascinating topic.',
            'Learn practical strategies and techniques that you can implement immediately to improve your skills and achieve better results.',
            'Explore the hidden aspects of this subject that most people overlook, and gain a competitive edge in your personal or professional life.',
            'This in-depth analysis reveals surprising findings that challenge conventional wisdom and offer new perspectives on important issues.',
            'Get expert tips and actionable advice that will help you navigate complex challenges and make informed decisions with confidence.',
            'Uncover the secrets to success in this field through real-world examples and proven methodologies that deliver measurable results.',
            'Transform your approach with these innovative ideas that combine cutting-edge research with practical applications for everyday use.',
            'Master the fundamentals and advanced concepts with this step-by-step guide designed for beginners and experienced professionals alike.',
        ];

        return $excerpts[array_rand($excerpts)];
    }

    private function generateContent($title)
    {
        $introductions = [
            "<p>In today's rapidly evolving landscape, understanding $title has become more crucial than ever. This comprehensive guide will take you through everything you need to know to stay ahead of the curve.</p>",
            "<p>The world of $title is constantly changing, and keeping up with the latest developments can be challenging. In this article, we break down the essential concepts and provide practical insights.</p>",
            "<p>Whether you're a beginner or an experienced professional, this deep dive into $title will provide valuable perspectives and actionable strategies for success.</p>",
            "<p>As technology and society continue to evolve, the importance of $title cannot be overstated. This exploration reveals key trends and opportunities you shouldn't miss.</p>"
        ];

        $bodySections = [
            "<h2>Key Benefits and Advantages</h2>
            <p>The advantages of implementing these strategies are numerous and significant. Research shows that organizations and individuals who embrace these principles experience:</p>
            <ul>
                <li>Increased efficiency and productivity</li>
                <li>Enhanced decision-making capabilities</li>
                <li>Improved customer satisfaction</li>
                <li>Greater competitive advantage</li>
                <li>Reduced costs and waste</li>
            </ul>",

            "<h2>Common Challenges and Solutions</h2>
            <p>Many professionals face similar obstacles when starting their journey. Here are the most common challenges and proven solutions:</p>
            <div class='bg-gray-50 p-4 rounded-lg my-4'>
                <strong>Challenge:</strong> Lack of proper resources and guidance<br>
                <strong>Solution:</strong> Implement structured learning paths and mentorship programs
            </div>",

            "<h2>Step-by-Step Implementation Guide</h2>
            <p>Follow these practical steps to get started immediately:</p>
            <ol>
                <li>Conduct a thorough assessment of your current situation</li>
                <li>Set clear, measurable goals and objectives</li>
                <li>Develop a detailed action plan with timelines</li>
                <li>Implement changes gradually and monitor progress</li>
                <li>Continuously evaluate and adjust your approach</li>
            </ol>",

            "<h2>Real-World Case Studies</h2>
            <p>Several organizations have successfully implemented these strategies with remarkable results:</p>
            <blockquote class='border-l-4 border-primary pl-4 my-4'>
                \"The transformation has been incredible. Within six months, we saw a 40% improvement in key metrics and significantly enhanced team morale.\"
            </blockquote>"
        ];

        $conclusions = [
            "<h2>Final Thoughts</h2>
            <p>The future of $title looks promising, with new opportunities emerging every day. By staying informed and adapting to changes, you can position yourself for long-term success.</p>",
            
            "<h2>Moving Forward</h2>
            <p>As we've explored, $title represents a significant opportunity for growth and innovation. The key is to start small, learn continuously, and scale your efforts over time.</p>",
            
            "<div class='bg-blue-50 p-6 rounded-lg mt-6'>
                <h3 class='text-xl font-bold mb-3'>Ready to Get Started?</h3>
                <p>Begin your journey today by implementing one small change. Remember, consistent action leads to meaningful results.</p>
            </div>"
        ];

        $content = $introductions[array_rand($introductions)];
        $content .= $bodySections[array_rand($bodySections)];
        $content .= $bodySections[array_rand($bodySections)];
        $content .= $conclusions[array_rand($conclusions)];

        return $content;
    }

    private function generateMetaDescription()
    {
        $descriptions = [
            'Learn expert strategies and proven techniques to achieve remarkable results. Comprehensive guide with practical tips and real-world examples.',
            'Discover the latest trends and insights in this detailed analysis. Get actionable advice and step-by-step implementation guides.',
            'Transform your approach with these innovative ideas and best practices. Perfect for beginners and experienced professionals alike.',
            'Master essential skills and advanced concepts with this complete resource. Includes case studies and practical applications.',
            'Uncover hidden opportunities and avoid common pitfalls with this expert guide. Evidence-based strategies that deliver results.',
        ];

        return $descriptions[array_rand($descriptions)];
    }

    private function updateCategoryPostCounts()
    {
        $categories = DB::table('categories')->get();
        
        foreach ($categories as $category) {
            $postCount = DB::table('post_categories')
                ->where('category_id', $category->id)
                ->count();
            
            DB::table('categories')
                ->where('id', $category->id)
                ->update(['post_count' => $postCount]);
        }
    }
}