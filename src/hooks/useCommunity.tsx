import { useState, useEffect, useCallback } from 'react';
import { supabase } from '@/integrations/supabase/client';
import { useAuth } from '@/hooks/useAuth';
import { toast } from 'sonner';

export interface CommunityProfile {
  id: string;
  user_id: string;
  display_name: string;
  bio: string | null;
  avatar_url: string | null;
  role: 'member' | 'instructor';
  followers_count: number;
  following_count: number;
  posts_count: number;
  created_at: string;
}

export interface CommunityPost {
  id: string;
  user_id: string;
  content: string;
  image_url: string | null;
  likes_count: number;
  comments_count: number;
  shares_count: number;
  created_at: string;
  profile?: CommunityProfile;
  isLiked?: boolean;
}

export interface PostComment {
  id: string;
  post_id: string;
  user_id: string;
  content: string;
  created_at: string;
  profile?: CommunityProfile;
}

export const useCommunity = () => {
  const { user } = useAuth();
  const [profile, setProfile] = useState<CommunityProfile | null>(null);
  const [posts, setPosts] = useState<CommunityPost[]>([]);
  const [loading, setLoading] = useState(true);
  const [hasProfile, setHasProfile] = useState(false);

  // Fetch community profile for current user
  const fetchProfile = useCallback(async () => {
    if (!user) {
      setProfile(null);
      setHasProfile(false);
      return;
    }

    try {
      const { data, error } = await supabase
        .from('community_profiles')
        .select('*')
        .eq('user_id', user.id)
        .maybeSingle();

      if (error) throw error;

      if (data) {
        setProfile(data as CommunityProfile);
        setHasProfile(true);
      } else {
        setProfile(null);
        setHasProfile(false);
      }
    } catch (error) {
      console.error('Error fetching community profile:', error);
    }
  }, [user]);

  // Fetch all posts with profiles
  const fetchPosts = useCallback(async () => {
    try {
      // Fetch posts
      const { data: postsData, error: postsError } = await supabase
        .from('community_posts')
        .select('*')
        .order('created_at', { ascending: false })
        .limit(50);

      if (postsError) throw postsError;

      if (!postsData || postsData.length === 0) {
        setPosts([]);
        return;
      }

      // Get unique user IDs
      const userIds = [...new Set(postsData.map(p => p.user_id))];

      // Fetch profiles for those users
      const { data: profilesData, error: profilesError } = await supabase
        .from('community_profiles')
        .select('*')
        .in('user_id', userIds);

      if (profilesError) throw profilesError;

      const profilesMap = new Map(
        (profilesData || []).map(p => [p.user_id, p as CommunityProfile])
      );

      // Check which posts the current user has liked
      let likedPostIds: string[] = [];
      if (user) {
        const { data: likesData } = await supabase
          .from('community_post_likes')
          .select('post_id')
          .eq('user_id', user.id);
        
        likedPostIds = (likesData || []).map(l => l.post_id);
      }

      // Combine posts with profiles
      const postsWithProfiles = postsData.map(post => ({
        ...post,
        profile: profilesMap.get(post.user_id),
        isLiked: likedPostIds.includes(post.id),
      })) as CommunityPost[];

      setPosts(postsWithProfiles);
    } catch (error) {
      console.error('Error fetching posts:', error);
    }
  }, [user]);

  // Create community profile
  const createProfile = async (displayName: string, bio: string, isInstructor: boolean) => {
    if (!user) {
      toast.error('You must be logged in');
      return { error: new Error('Not logged in') };
    }

    try {
      const { data, error } = await supabase
        .from('community_profiles')
        .insert({
          user_id: user.id,
          display_name: displayName,
          bio,
          role: isInstructor ? 'instructor' : 'member',
        })
        .select()
        .single();

      if (error) throw error;

      setProfile(data as CommunityProfile);
      setHasProfile(true);
      toast.success('Community profile created!');
      return { error: null };
    } catch (error: any) {
      toast.error(error.message || 'Failed to create profile');
      return { error };
    }
  };

  // Update community profile
  const updateProfile = async (updates: Partial<CommunityProfile>) => {
    if (!user) return { error: new Error('Not logged in') };

    try {
      const { error } = await supabase
        .from('community_profiles')
        .update(updates)
        .eq('user_id', user.id);

      if (error) throw error;

      setProfile(prev => prev ? { ...prev, ...updates } : null);
      toast.success('Profile updated!');
      return { error: null };
    } catch (error: any) {
      toast.error(error.message || 'Failed to update profile');
      return { error };
    }
  };

  // Create a post
  const createPost = async (content: string, imageUrl?: string) => {
    if (!user || !hasProfile) {
      toast.error('Create a community profile first');
      return { error: new Error('No profile') };
    }

    try {
      const { data, error } = await supabase
        .from('community_posts')
        .insert({
          user_id: user.id,
          content,
          image_url: imageUrl || null,
        })
        .select()
        .single();

      if (error) throw error;

      // Add the new post to the list
      const newPost = { ...data, profile, isLiked: false } as CommunityPost;
      setPosts(prev => [newPost, ...prev]);
      toast.success('Post created!');
      return { error: null, post: newPost };
    } catch (error: any) {
      toast.error(error.message || 'Failed to create post');
      return { error };
    }
  };

  // Delete a post
  const deletePost = async (postId: string) => {
    if (!user) return { error: new Error('Not logged in') };

    try {
      const { error } = await supabase
        .from('community_posts')
        .delete()
        .eq('id', postId)
        .eq('user_id', user.id);

      if (error) throw error;

      setPosts(prev => prev.filter(p => p.id !== postId));
      toast.success('Post deleted');
      return { error: null };
    } catch (error: any) {
      toast.error(error.message || 'Failed to delete post');
      return { error };
    }
  };

  // Like/unlike a post
  const toggleLike = async (postId: string) => {
    if (!user) {
      toast.error('Please log in to like posts');
      return;
    }

    const post = posts.find(p => p.id === postId);
    if (!post) return;

    try {
      if (post.isLiked) {
        // Unlike
        await supabase
          .from('community_post_likes')
          .delete()
          .eq('post_id', postId)
          .eq('user_id', user.id);

        setPosts(prev => prev.map(p => 
          p.id === postId 
            ? { ...p, isLiked: false, likes_count: p.likes_count - 1 }
            : p
        ));
      } else {
        // Like
        await supabase
          .from('community_post_likes')
          .insert({ post_id: postId, user_id: user.id });

        setPosts(prev => prev.map(p => 
          p.id === postId 
            ? { ...p, isLiked: true, likes_count: p.likes_count + 1 }
            : p
        ));
      }
    } catch (error) {
      console.error('Error toggling like:', error);
    }
  };

  // Add comment
  const addComment = async (postId: string, content: string) => {
    if (!user) {
      toast.error('Please log in to comment');
      return { error: new Error('Not logged in') };
    }

    try {
      const { error } = await supabase
        .from('community_post_comments')
        .insert({
          post_id: postId,
          user_id: user.id,
          content,
        });

      if (error) throw error;

      // Update comment count locally
      setPosts(prev => prev.map(p => 
        p.id === postId 
          ? { ...p, comments_count: p.comments_count + 1 }
          : p
      ));

      return { error: null };
    } catch (error: any) {
      toast.error(error.message || 'Failed to add comment');
      return { error };
    }
  };

  // Fetch comments for a post
  const fetchComments = async (postId: string) => {
    try {
      const { data: commentsData, error: commentsError } = await supabase
        .from('community_post_comments')
        .select('*')
        .eq('post_id', postId)
        .order('created_at', { ascending: true });

      if (commentsError) throw commentsError;

      if (!commentsData || commentsData.length === 0) {
        return [];
      }

      // Get profiles
      const userIds = [...new Set(commentsData.map(c => c.user_id))];
      const { data: profilesData } = await supabase
        .from('community_profiles')
        .select('*')
        .in('user_id', userIds);

      const profilesMap = new Map(
        (profilesData || []).map(p => [p.user_id, p as CommunityProfile])
      );

      return commentsData.map(comment => ({
        ...comment,
        profile: profilesMap.get(comment.user_id),
      })) as PostComment[];
    } catch (error) {
      console.error('Error fetching comments:', error);
      return [];
    }
  };

  // Check if user is an instructor
  const checkIsInstructor = async (): Promise<boolean> => {
    if (!user) return false;

    try {
      const { data } = await supabase
        .from('instructors')
        .select('id')
        .eq('user_id', user.id)
        .maybeSingle();

      return !!data;
    } catch {
      return false;
    }
  };

  useEffect(() => {
    const loadData = async () => {
      setLoading(true);
      await Promise.all([fetchProfile(), fetchPosts()]);
      setLoading(false);
    };

    loadData();
  }, [fetchProfile, fetchPosts]);

  return {
    user,
    profile,
    posts,
    loading,
    hasProfile,
    createProfile,
    updateProfile,
    createPost,
    deletePost,
    toggleLike,
    addComment,
    fetchComments,
    checkIsInstructor,
    refreshPosts: fetchPosts,
  };
};