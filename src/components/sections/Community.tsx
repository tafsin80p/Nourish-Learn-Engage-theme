import { MessageCircle, Heart, Users, Video } from 'lucide-react';
import { Button } from '@/components/ui/button';

const features = [
  {
    icon: MessageCircle,
    title: 'Discussion Forums',
    description: 'Connect with like-minded individuals in topic-based conversations.',
  },
  {
    icon: Video,
    title: 'Live Sessions',
    description: 'Join weekly live classes and Q&A sessions with wellness experts.',
  },
  {
    icon: Users,
    title: 'Support Groups',
    description: 'Find your tribe in focused groups for every wellness journey.',
  },
  {
    icon: Heart,
    title: 'Member Stories',
    description: 'Share your wins and get inspired by transformation stories.',
  },
];

const Community = () => {
  return (
    <section id="community" className="section-padding">
      <div className="container-wellness">
        <div className="grid lg:grid-cols-2 gap-16 items-center">
          {/* Left Content */}
          <div>
            <p className="text-caption mb-4">Community</p>
            <h2 className="heading-section text-foreground mb-6">
              You're Not Alone on This Journey
            </h2>
            <p className="text-body text-lg mb-8">
              Join a vibrant community of wellness seekers. Share experiences, 
              find accountability partners, and grow together with thousands of 
              members who understand your path.
            </p>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
              {features.map((feature) => (
                <div key={feature.title} className="flex gap-4">
                  <div className="flex-shrink-0 w-12 h-12 rounded-xl bg-accent/30 flex items-center justify-center">
                    <feature.icon className="w-5 h-5 text-olive" />
                  </div>
                  <div>
                    <h3 className="font-medium text-foreground mb-1">{feature.title}</h3>
                    <p className="text-sm text-muted-foreground">{feature.description}</p>
                  </div>
                </div>
              ))}
            </div>

            <Button className="btn-olive">
              Join Our Community
            </Button>
          </div>

          {/* Right: Community Preview */}
          <div className="relative">
            {/* Main Card */}
            <div className="bg-card rounded-3xl p-8 shadow-[var(--shadow-elevated)] border border-border/50">
              {/* Header */}
              <div className="flex items-center justify-between mb-6">
                <h3 className="font-serif text-xl font-medium text-foreground">Community Feed</h3>
                <span className="px-3 py-1 bg-olive/10 text-olive text-xs font-medium rounded-full">
                  Live Now
                </span>
              </div>

              {/* Posts */}
              <div className="space-y-4">
                {[
                  {
                    name: 'Sarah M.',
                    avatar: 'S',
                    time: '2h ago',
                    content: 'Just completed my 30-day meditation challenge! The support from this community made all the difference. 🧘‍♀️',
                    likes: 47,
                    comments: 12,
                  },
                  {
                    name: 'Michael R.',
                    avatar: 'M',
                    time: '4h ago',
                    content: 'Starting the Nourishing Nutrition course today. Any tips from those who\'ve completed it?',
                    likes: 23,
                    comments: 31,
                  },
                  {
                    name: 'Emma L.',
                    avatar: 'E',
                    time: '6h ago',
                    content: 'Morning yoga flow done ✨ Feeling grateful for this beautiful community.',
                    likes: 89,
                    comments: 8,
                  },
                ].map((post, index) => (
                  <div
                    key={index}
                    className="p-4 rounded-xl bg-muted/50 hover:bg-muted transition-colors"
                  >
                    <div className="flex gap-3">
                      <div className="w-10 h-10 rounded-full bg-secondary flex items-center justify-center text-sm font-medium text-foreground">
                        {post.avatar}
                      </div>
                      <div className="flex-1">
                        <div className="flex items-center gap-2 mb-1">
                          <span className="font-medium text-sm text-foreground">{post.name}</span>
                          <span className="text-xs text-muted-foreground">{post.time}</span>
                        </div>
                        <p className="text-sm text-muted-foreground leading-relaxed">
                          {post.content}
                        </p>
                        <div className="flex items-center gap-4 mt-3 text-xs text-muted-foreground">
                          <button className="flex items-center gap-1 hover:text-primary transition-colors">
                            <Heart className="w-3.5 h-3.5" />
                            <span>{post.likes}</span>
                          </button>
                          <button className="flex items-center gap-1 hover:text-primary transition-colors">
                            <MessageCircle className="w-3.5 h-3.5" />
                            <span>{post.comments}</span>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </div>

            {/* Floating Stats */}
            <div className="absolute -bottom-6 -left-6 bg-card rounded-2xl p-4 shadow-[var(--shadow-soft)] border border-border/50">
              <div className="flex items-center gap-3">
                <div className="flex -space-x-2">
                  {['A', 'B', 'C', 'D'].map((letter, i) => (
                    <div
                      key={i}
                      className="w-8 h-8 rounded-full bg-secondary border-2 border-card flex items-center justify-center text-xs font-medium"
                    >
                      {letter}
                    </div>
                  ))}
                </div>
                <div>
                  <p className="font-medium text-sm text-foreground">10,847 members</p>
                  <p className="text-xs text-muted-foreground">Online now: 234</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Community;
