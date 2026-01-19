import { useState } from 'react';
import { Heart, MessageCircle, Share2, MoreHorizontal, Image, Send, Users, TrendingUp, Search, GraduationCap, User, Bookmark, MapPin, Calendar, Sparkles } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { Badge } from '@/components/ui/badge';
import Navbar from '@/components/layout/Navbar';
import Footer from '@/components/layout/Footer';
import { motion } from 'framer-motion';

// Dummy data for posts
const dummyPosts = [
  {
    id: '1',
    author: {
      name: 'Sarah Mitchell',
      avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150',
      role: 'instructor',
      isVerified: true,
    },
    content: 'Just finished an amazing sunrise yoga session on the beach! 🧘‍♀️ There is something magical about greeting the day with sun salutations. Who else loves morning practice?\n\n#MindfulMorning #YogaLife #WellnessJourney',
    image: 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800',
    likes: 234,
    comments: 45,
    shares: 12,
    timeAgo: '2h ago',
    isLiked: true,
    isSaved: false,
  },
  {
    id: '2',
    author: {
      name: 'Michael Chen',
      avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150',
      role: 'member',
      isVerified: false,
    },
    content: 'Day 30 of my meditation challenge! 🎉 I never thought I could quiet my mind for even 5 minutes, but here I am doing 20-minute sessions. The key was consistency over perfection.\n\nThanks @FLOARA for the guided sessions!',
    image: null,
    likes: 89,
    comments: 23,
    shares: 5,
    timeAgo: '4h ago',
    isLiked: false,
    isSaved: true,
  },
  {
    id: '3',
    author: {
      name: 'Emma Rodriguez',
      avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150',
      role: 'instructor',
      isVerified: true,
    },
    content: 'New healthy recipe alert! 🥗\n\nThis Buddha bowl is packed with:\n• Quinoa\n• Roasted chickpeas\n• Fresh avocado\n• Rainbow veggies\n• Tahini dressing\n\nPerfect post-workout fuel! Recipe in my latest class.',
    image: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800',
    likes: 567,
    comments: 78,
    shares: 34,
    timeAgo: '6h ago',
    isLiked: false,
    isSaved: false,
  },
  {
    id: '4',
    author: {
      name: 'David Park',
      avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150',
      role: 'member',
      isVerified: false,
    },
    content: 'Started my fitness journey 3 months ago and I am finally seeing results! 💪 Down 15 lbs and feeling stronger than ever. The FLOARA community has been so supportive throughout this journey. You all inspire me daily!',
    image: null,
    likes: 345,
    comments: 67,
    shares: 8,
    timeAgo: '8h ago',
    isLiked: true,
    isSaved: false,
  },
  {
    id: '5',
    author: {
      name: 'Luna Williams',
      avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150',
      role: 'instructor',
      isVerified: true,
    },
    content: 'Breathing exercise for stress relief:\n\n1. Inhale for 4 counts\n2. Hold for 7 counts\n3. Exhale for 8 counts\n\nRepeat 4 times. This 4-7-8 technique activates your parasympathetic nervous system. Try it before bed! 😴✨',
    image: 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800',
    likes: 892,
    comments: 156,
    shares: 89,
    timeAgo: '12h ago',
    isLiked: false,
    isSaved: true,
  },
];

// Dummy suggested users
const suggestedUsers = [
  {
    id: '1',
    name: 'Alex Thompson',
    avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150',
    role: 'instructor',
    specialty: 'HIIT & Strength',
    followers: '12.5K',
  },
  {
    id: '2',
    name: 'Priya Sharma',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=150',
    role: 'instructor',
    specialty: 'Meditation',
    followers: '8.2K',
  },
  {
    id: '3',
    name: 'James Wilson',
    avatar: 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=150',
    role: 'member',
    specialty: 'Yoga Enthusiast',
    followers: '2.1K',
  },
];

// Trending topics
const trendingTopics = [
  { tag: '#MindfulMorning', posts: 1234 },
  { tag: '#WellnessJourney', posts: 987 },
  { tag: '#HealthyRecipes', posts: 856 },
  { tag: '#YogaEveryday', posts: 743 },
  { tag: '#MeditationTips', posts: 654 },
];

// Upcoming events
const upcomingEvents = [
  {
    id: '1',
    title: 'Live Sunrise Yoga',
    date: 'Tomorrow, 6:00 AM',
    instructor: 'Sarah Mitchell',
    attendees: 234,
  },
  {
    id: '2',
    title: 'Nutrition Workshop',
    date: 'Sat, Jan 15, 2:00 PM',
    instructor: 'Emma Rodriguez',
    attendees: 156,
  },
];

const Community = () => {
  const [likedPosts, setLikedPosts] = useState<Record<string, boolean>>({
    '1': true,
    '4': true,
  });
  const [savedPosts, setSavedPosts] = useState<Record<string, boolean>>({
    '2': true,
    '5': true,
  });

  const toggleLike = (postId: string) => {
    setLikedPosts(prev => ({ ...prev, [postId]: !prev[postId] }));
  };

  const toggleSave = (postId: string) => {
    setSavedPosts(prev => ({ ...prev, [postId]: !prev[postId] }));
  };

  return (
    <div className="min-h-screen bg-muted/30">
      <Navbar />
      
      <main className="pt-24 pb-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            {/* Left Sidebar */}
            <aside className="hidden lg:block lg:col-span-3">
              <div className="sticky top-28 space-y-6">
                
                {/* User Profile Card */}
                <motion.div 
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.1 }}
                  className="bg-card rounded-2xl overflow-hidden shadow-sm border border-border/50"
                >
                  {/* Cover Image */}
                  <div className="h-20 bg-gradient-to-r from-primary/20 via-primary/10 to-olive/20" />
                  
                  <div className="p-5 -mt-10">
                    <Avatar className="w-16 h-16 border-4 border-card">
                      <AvatarImage src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=150" className="object-cover" />
                      <AvatarFallback className="bg-primary/20 text-primary font-serif text-lg">JD</AvatarFallback>
                    </Avatar>
                    <h3 className="font-serif font-medium text-foreground mt-3">Jessica Davis</h3>
                    <p className="text-sm text-muted-foreground">Wellness Enthusiast</p>
                    
                    <div className="grid grid-cols-3 gap-2 mt-4 pt-4 border-t border-border/50">
                      <div className="text-center">
                        <p className="font-serif font-medium text-foreground">24</p>
                        <p className="text-xs text-muted-foreground">Posts</p>
                      </div>
                      <div className="text-center">
                        <p className="font-serif font-medium text-foreground">128</p>
                        <p className="text-xs text-muted-foreground">Following</p>
                      </div>
                      <div className="text-center">
                        <p className="font-serif font-medium text-foreground">89</p>
                        <p className="text-xs text-muted-foreground">Followers</p>
                      </div>
                    </div>
                  </div>
                </motion.div>

                {/* Navigation */}
                <motion.div 
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.2 }}
                  className="bg-card rounded-2xl p-4 shadow-sm border border-border/50"
                >
                  <nav className="space-y-1">
                    <a href="#" className="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary font-medium transition-colors">
                      <Users className="w-5 h-5" />
                      News Feed
                    </a>
                    <a href="#" className="flex items-center gap-3 px-4 py-3 rounded-xl text-muted-foreground hover:bg-muted/50 hover:text-foreground transition-colors">
                      <Bookmark className="w-5 h-5" />
                      Saved Posts
                    </a>
                    <a href="#" className="flex items-center gap-3 px-4 py-3 rounded-xl text-muted-foreground hover:bg-muted/50 hover:text-foreground transition-colors">
                      <Calendar className="w-5 h-5" />
                      Events
                    </a>
                    <a href="#" className="flex items-center gap-3 px-4 py-3 rounded-xl text-muted-foreground hover:bg-muted/50 hover:text-foreground transition-colors">
                      <Sparkles className="w-5 h-5" />
                      Challenges
                    </a>
                  </nav>
                </motion.div>

                {/* Upcoming Events */}
                <motion.div 
                  initial={{ opacity: 0, x: -20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.3 }}
                  className="bg-card rounded-2xl p-5 shadow-sm border border-border/50"
                >
                  <div className="flex items-center gap-2 mb-4">
                    <Calendar className="w-5 h-5 text-primary" />
                    <h3 className="font-serif font-medium text-foreground">Upcoming Events</h3>
                  </div>
                  <div className="space-y-4">
                    {upcomingEvents.map((event) => (
                      <div key={event.id} className="group cursor-pointer">
                        <h4 className="font-medium text-foreground group-hover:text-primary transition-colors text-sm">
                          {event.title}
                        </h4>
                        <p className="text-xs text-muted-foreground mt-0.5">{event.date}</p>
                        <p className="text-xs text-muted-foreground">with {event.instructor}</p>
                      </div>
                    ))}
                  </div>
                  <Button variant="ghost" size="sm" className="w-full mt-4 text-primary">
                    View All Events
                  </Button>
                </motion.div>
              </div>
            </aside>

            {/* Main Feed */}
            <div className="lg:col-span-6 space-y-6">
              
              {/* Create Post */}
              <motion.div 
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ delay: 0.1 }}
                className="bg-card rounded-2xl p-5 shadow-sm border border-border/50"
              >
                <div className="flex items-start gap-4">
                  <Avatar className="w-11 h-11">
                    <AvatarImage src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=150" className="object-cover" />
                    <AvatarFallback className="bg-primary/20 text-primary font-serif">JD</AvatarFallback>
                  </Avatar>
                  <div className="flex-1">
                    <Textarea 
                      placeholder="Share your wellness journey..." 
                      className="min-h-[80px] resize-none border-0 bg-muted/50 focus-visible:ring-1 focus-visible:ring-primary/30 rounded-xl"
                    />
                    <div className="flex items-center justify-between mt-4 pt-4 border-t border-border/50">
                      <div className="flex items-center gap-1">
                        <Button variant="ghost" size="sm" className="text-muted-foreground hover:text-primary">
                          <Image className="w-5 h-5 mr-1.5" />
                          Photo
                        </Button>
                      </div>
                      <Button size="sm">
                        <Send className="w-4 h-4 mr-2" />
                        Post
                      </Button>
                    </div>
                  </div>
                </div>
              </motion.div>

              {/* Posts Feed */}
              {dummyPosts.map((post, index) => (
                <motion.article 
                  key={post.id}
                  initial={{ opacity: 0, y: 20 }}
                  animate={{ opacity: 1, y: 0 }}
                  transition={{ delay: 0.15 + index * 0.1 }}
                  className="bg-card rounded-2xl shadow-sm border border-border/50 overflow-hidden"
                >
                  {/* Post Header */}
                  <div className="p-5 pb-4">
                    <div className="flex items-start justify-between">
                      <div className="flex items-center gap-3">
                        <Avatar className="w-11 h-11">
                          <AvatarImage src={post.author.avatar} className="object-cover" />
                          <AvatarFallback className="bg-primary/20 text-primary font-serif">
                            {post.author.name.split(' ').map(n => n[0]).join('')}
                          </AvatarFallback>
                        </Avatar>
                        <div>
                          <div className="flex items-center gap-2">
                            <h4 className="font-medium text-foreground">{post.author.name}</h4>
                            {post.author.role === 'instructor' && (
                              <Badge variant="secondary" className="text-xs gap-1 py-0">
                                <GraduationCap className="w-3 h-3" />
                                Instructor
                              </Badge>
                            )}
                          </div>
                          <p className="text-sm text-muted-foreground">{post.timeAgo}</p>
                        </div>
                      </div>
                      <Button variant="ghost" size="icon" className="text-muted-foreground h-8 w-8">
                        <MoreHorizontal className="w-5 h-5" />
                      </Button>
                    </div>
                    <p className="mt-4 text-foreground whitespace-pre-line leading-relaxed">{post.content}</p>
                  </div>

                  {/* Post Image */}
                  {post.image && (
                    <div className="relative">
                      <img 
                        src={post.image} 
                        alt="" 
                        className="w-full h-72 object-cover"
                      />
                    </div>
                  )}

                  {/* Post Actions */}
                  <div className="p-5 pt-4">
                    <div className="flex items-center justify-between text-sm text-muted-foreground mb-4">
                      <div className="flex items-center gap-4">
                        <span>{likedPosts[post.id] ? post.likes + 1 : post.likes} likes</span>
                        <span>{post.comments} comments</span>
                      </div>
                      <span>{post.shares} shares</span>
                    </div>
                    <div className="flex items-center justify-between pt-4 border-t border-border/50">
                      <Button 
                        variant="ghost" 
                        size="sm"
                        className={`flex-1 ${likedPosts[post.id] ? 'text-primary' : 'text-muted-foreground'} hover:text-primary`}
                        onClick={() => toggleLike(post.id)}
                      >
                        <Heart className={`w-5 h-5 mr-2 ${likedPosts[post.id] ? 'fill-primary' : ''}`} />
                        Like
                      </Button>
                      <Button variant="ghost" size="sm" className="flex-1 text-muted-foreground hover:text-primary">
                        <MessageCircle className="w-5 h-5 mr-2" />
                        Comment
                      </Button>
                      <Button variant="ghost" size="sm" className="flex-1 text-muted-foreground hover:text-primary">
                        <Share2 className="w-5 h-5 mr-2" />
                        Share
                      </Button>
                      <Button 
                        variant="ghost" 
                        size="icon"
                        className={`${savedPosts[post.id] ? 'text-primary' : 'text-muted-foreground'} hover:text-primary`}
                        onClick={() => toggleSave(post.id)}
                      >
                        <Bookmark className={`w-5 h-5 ${savedPosts[post.id] ? 'fill-primary' : ''}`} />
                      </Button>
                    </div>
                  </div>
                </motion.article>
              ))}

              {/* Load More */}
              <div className="text-center py-4">
                <Button variant="outline" className="px-8">
                  Load More Posts
                </Button>
              </div>
            </div>

            {/* Right Sidebar */}
            <aside className="hidden lg:block lg:col-span-3">
              <div className="sticky top-28 space-y-6">
                
                {/* Search */}
                <motion.div 
                  initial={{ opacity: 0, x: 20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.1 }}
                  className="bg-card rounded-2xl p-4 shadow-sm border border-border/50"
                >
                  <div className="relative">
                    <Search className="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground" />
                    <Input 
                      placeholder="Search community..." 
                      className="pl-10 bg-muted/50 border-0 focus-visible:ring-1 focus-visible:ring-primary/30"
                    />
                  </div>
                </motion.div>

                {/* Trending Topics */}
                <motion.div 
                  initial={{ opacity: 0, x: 20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.2 }}
                  className="bg-card rounded-2xl p-5 shadow-sm border border-border/50"
                >
                  <div className="flex items-center gap-2 mb-4">
                    <TrendingUp className="w-5 h-5 text-primary" />
                    <h3 className="font-serif font-medium text-foreground">Trending Topics</h3>
                  </div>
                  <div className="space-y-3">
                    {trendingTopics.map((topic, index) => (
                      <a 
                        key={topic.tag}
                        href="#"
                        className="flex items-center justify-between group"
                      >
                        <div className="flex items-center gap-2">
                          <span className="text-sm text-muted-foreground">{index + 1}</span>
                          <span className="text-sm font-medium text-foreground group-hover:text-primary transition-colors">
                            {topic.tag}
                          </span>
                        </div>
                        <span className="text-xs text-muted-foreground">{topic.posts} posts</span>
                      </a>
                    ))}
                  </div>
                </motion.div>

                {/* Suggested Users */}
                <motion.div 
                  initial={{ opacity: 0, x: 20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.3 }}
                  className="bg-card rounded-2xl p-5 shadow-sm border border-border/50"
                >
                  <div className="flex items-center gap-2 mb-4">
                    <Users className="w-5 h-5 text-primary" />
                    <h3 className="font-serif font-medium text-foreground">Suggested For You</h3>
                  </div>
                  <div className="space-y-4">
                    {suggestedUsers.map((user) => (
                      <div key={user.id} className="flex items-center gap-3">
                        <Avatar className="w-10 h-10">
                          <AvatarImage src={user.avatar} className="object-cover" />
                          <AvatarFallback className="bg-primary/20 text-primary font-serif text-sm">
                            {user.name.split(' ').map(n => n[0]).join('')}
                          </AvatarFallback>
                        </Avatar>
                        <div className="flex-1 min-w-0">
                          <div className="flex items-center gap-1.5">
                            <h4 className="font-medium text-foreground text-sm truncate">{user.name}</h4>
                            {user.role === 'instructor' && (
                              <GraduationCap className="w-3.5 h-3.5 text-primary flex-shrink-0" />
                            )}
                          </div>
                          <p className="text-xs text-muted-foreground truncate">{user.specialty}</p>
                        </div>
                        <Button variant="outline" size="sm" className="text-xs h-8">
                          Follow
                        </Button>
                      </div>
                    ))}
                  </div>
                  <Button variant="ghost" size="sm" className="w-full mt-4 text-primary">
                    View More
                  </Button>
                </motion.div>

                {/* Community Stats */}
                <motion.div 
                  initial={{ opacity: 0, x: 20 }}
                  animate={{ opacity: 1, x: 0 }}
                  transition={{ delay: 0.4 }}
                  className="bg-gradient-to-br from-primary/10 via-olive/10 to-primary/5 rounded-2xl p-5 border border-border/50"
                >
                  <h3 className="font-serif font-medium text-foreground mb-4">Community Stats</h3>
                  <div className="grid grid-cols-2 gap-4">
                    <div className="text-center p-3 bg-card/50 rounded-xl">
                      <p className="text-2xl font-serif font-medium text-primary">25K+</p>
                      <p className="text-xs text-muted-foreground">Members</p>
                    </div>
                    <div className="text-center p-3 bg-card/50 rounded-xl">
                      <p className="text-2xl font-serif font-medium text-primary">150+</p>
                      <p className="text-xs text-muted-foreground">Instructors</p>
                    </div>
                    <div className="text-center p-3 bg-card/50 rounded-xl">
                      <p className="text-2xl font-serif font-medium text-primary">5K+</p>
                      <p className="text-xs text-muted-foreground">Daily Posts</p>
                    </div>
                    <div className="text-center p-3 bg-card/50 rounded-xl">
                      <p className="text-2xl font-serif font-medium text-primary">98%</p>
                      <p className="text-xs text-muted-foreground">Positive</p>
                    </div>
                  </div>
                </motion.div>
              </div>
            </aside>
          </div>
        </div>
      </main>

      <Footer />
    </div>
  );
};

export default Community;
