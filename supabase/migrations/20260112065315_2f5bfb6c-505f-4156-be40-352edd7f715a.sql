-- Create enum for app roles
CREATE TYPE public.app_role AS ENUM ('admin', 'instructor', 'user');

-- Create user_roles table for role management
CREATE TABLE public.user_roles (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES auth.users(id) ON DELETE CASCADE NOT NULL,
    role app_role NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    UNIQUE (user_id, role)
);

-- Enable RLS on user_roles
ALTER TABLE public.user_roles ENABLE ROW LEVEL SECURITY;

-- Create security definer function to check roles
CREATE OR REPLACE FUNCTION public.has_role(_user_id UUID, _role app_role)
RETURNS BOOLEAN
LANGUAGE sql
STABLE
SECURITY DEFINER
SET search_path = public
AS $$
  SELECT EXISTS (
    SELECT 1
    FROM public.user_roles
    WHERE user_id = _user_id
      AND role = _role
  )
$$;

-- RLS policies for user_roles
CREATE POLICY "Users can view their own roles"
ON public.user_roles FOR SELECT
USING (auth.uid() = user_id);

CREATE POLICY "Admins can manage all roles"
ON public.user_roles FOR ALL
USING (public.has_role(auth.uid(), 'admin'));

-- Create instructors table
CREATE TABLE public.instructors (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID REFERENCES auth.users(id) ON DELETE CASCADE NOT NULL UNIQUE,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    specialty TEXT NOT NULL,
    bio TEXT,
    image TEXT,
    experience TEXT,
    certifications TEXT[] DEFAULT '{}',
    social_links JSONB DEFAULT '{}',
    categories TEXT[] DEFAULT '{}',
    is_approved BOOLEAN DEFAULT false,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now()
);

-- Enable RLS on instructors
ALTER TABLE public.instructors ENABLE ROW LEVEL SECURITY;

-- RLS policies for instructors
CREATE POLICY "Anyone can view approved instructors"
ON public.instructors FOR SELECT
USING (is_approved = true OR auth.uid() = user_id);

CREATE POLICY "Instructors can insert their own profile"
ON public.instructors FOR INSERT
WITH CHECK (auth.uid() = user_id);

CREATE POLICY "Instructors can update their own profile"
ON public.instructors FOR UPDATE
USING (auth.uid() = user_id);

-- Create instructor_courses table
CREATE TABLE public.instructor_courses (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    instructor_id UUID REFERENCES public.instructors(id) ON DELETE CASCADE NOT NULL,
    title TEXT NOT NULL,
    description TEXT,
    category TEXT NOT NULL,
    duration TEXT,
    level TEXT DEFAULT 'beginner',
    thumbnail TEXT,
    price DECIMAL(10,2) DEFAULT 0,
    is_published BOOLEAN DEFAULT false,
    students_count INTEGER DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0,
    created_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    updated_at TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now()
);

-- Enable RLS on instructor_courses
ALTER TABLE public.instructor_courses ENABLE ROW LEVEL SECURITY;

-- RLS policies for instructor_courses
CREATE POLICY "Anyone can view published courses"
ON public.instructor_courses FOR SELECT
USING (is_published = true OR EXISTS (
    SELECT 1 FROM public.instructors WHERE id = instructor_id AND user_id = auth.uid()
));

CREATE POLICY "Instructors can insert their own courses"
ON public.instructor_courses FOR INSERT
WITH CHECK (EXISTS (
    SELECT 1 FROM public.instructors WHERE id = instructor_id AND user_id = auth.uid()
));

CREATE POLICY "Instructors can update their own courses"
ON public.instructor_courses FOR UPDATE
USING (EXISTS (
    SELECT 1 FROM public.instructors WHERE id = instructor_id AND user_id = auth.uid()
));

CREATE POLICY "Instructors can delete their own courses"
ON public.instructor_courses FOR DELETE
USING (EXISTS (
    SELECT 1 FROM public.instructors WHERE id = instructor_id AND user_id = auth.uid()
));

-- Add triggers for updated_at
CREATE TRIGGER update_instructors_updated_at
BEFORE UPDATE ON public.instructors
FOR EACH ROW
EXECUTE FUNCTION public.update_updated_at_column();

CREATE TRIGGER update_instructor_courses_updated_at
BEFORE UPDATE ON public.instructor_courses
FOR EACH ROW
EXECUTE FUNCTION public.update_updated_at_column();

-- Function to auto-assign instructor role on instructor creation
CREATE OR REPLACE FUNCTION public.handle_instructor_registration()
RETURNS TRIGGER
LANGUAGE plpgsql
SECURITY DEFINER
SET search_path = public
AS $$
BEGIN
  INSERT INTO public.user_roles (user_id, role)
  VALUES (NEW.user_id, 'instructor')
  ON CONFLICT (user_id, role) DO NOTHING;
  RETURN NEW;
END;
$$;

-- Trigger to assign instructor role
CREATE TRIGGER on_instructor_created
AFTER INSERT ON public.instructors
FOR EACH ROW
EXECUTE FUNCTION public.handle_instructor_registration();