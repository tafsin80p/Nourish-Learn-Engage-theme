import { useState, useEffect, createContext, useContext } from 'react';
import { supabase } from '@/integrations/supabase/client';
import { User } from '@supabase/supabase-js';

interface Instructor {
  id: string;
  user_id: string;
  name: string;
  email: string;
  specialty: string;
  bio: string | null;
  image: string | null;
  experience: string | null;
  certifications: string[];
  social_links: Record<string, string>;
  categories: string[];
  is_approved: boolean;
  created_at: string;
  updated_at: string;
}

interface InstructorCourse {
  id: string;
  instructor_id: string;
  title: string;
  description: string | null;
  category: string;
  duration: string | null;
  level: string;
  thumbnail: string | null;
  price: number;
  is_published: boolean;
  students_count: number;
  rating: number;
  created_at: string;
  updated_at: string;
}

interface InstructorContextType {
  user: User | null;
  instructor: Instructor | null;
  courses: InstructorCourse[];
  isLoading: boolean;
  isInstructor: boolean;
  refreshInstructor: () => Promise<void>;
  refreshCourses: () => Promise<void>;
}

const InstructorContext = createContext<InstructorContextType | undefined>(undefined);

export const InstructorProvider = ({ children }: { children: React.ReactNode }) => {
  const [user, setUser] = useState<User | null>(null);
  const [instructor, setInstructor] = useState<Instructor | null>(null);
  const [courses, setCourses] = useState<InstructorCourse[]>([]);
  const [isLoading, setIsLoading] = useState(true);

  const fetchInstructor = async (userId: string) => {
    const { data, error } = await supabase
      .from('instructors')
      .select('*')
      .eq('user_id', userId)
      .single();

    if (!error && data) {
      setInstructor(data as Instructor);
      return data;
    }
    return null;
  };

  const fetchCourses = async (instructorId: string) => {
    const { data, error } = await supabase
      .from('instructor_courses')
      .select('*')
      .eq('instructor_id', instructorId)
      .order('created_at', { ascending: false });

    if (!error && data) {
      setCourses(data as InstructorCourse[]);
    }
  };

  const refreshInstructor = async () => {
    if (user) {
      await fetchInstructor(user.id);
    }
  };

  const refreshCourses = async () => {
    if (instructor) {
      await fetchCourses(instructor.id);
    }
  };

  useEffect(() => {
    const { data: { subscription } } = supabase.auth.onAuthStateChange(
      (event, session) => {
        setUser(session?.user ?? null);
        
        if (session?.user) {
          setTimeout(async () => {
            const instructorData = await fetchInstructor(session.user.id);
            if (instructorData) {
              await fetchCourses(instructorData.id);
            }
            setIsLoading(false);
          }, 0);
        } else {
          setInstructor(null);
          setCourses([]);
          setIsLoading(false);
        }
      }
    );

    supabase.auth.getSession().then(({ data: { session } }) => {
      setUser(session?.user ?? null);
      
      if (session?.user) {
        fetchInstructor(session.user.id).then((instructorData) => {
          if (instructorData) {
            fetchCourses(instructorData.id);
          }
          setIsLoading(false);
        });
      } else {
        setIsLoading(false);
      }
    });

    return () => subscription.unsubscribe();
  }, []);

  return (
    <InstructorContext.Provider
      value={{
        user,
        instructor,
        courses,
        isLoading,
        isInstructor: !!instructor,
        refreshInstructor,
        refreshCourses,
      }}
    >
      {children}
    </InstructorContext.Provider>
  );
};

export const useInstructor = () => {
  const context = useContext(InstructorContext);
  if (context === undefined) {
    throw new Error('useInstructor must be used within an InstructorProvider');
  }
  return context;
};
