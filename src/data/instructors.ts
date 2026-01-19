export interface Instructor {
  id: string;
  name: string;
  specialty: string;
  bio: string;
  fullBio: string;
  image: string;
  classes: number;
  students: number;
  rating: number;
  experience: string;
  certifications: string[];
  socialLinks: {
    instagram?: string;
    youtube?: string;
    website?: string;
  };
  categories: string[];
}

export const instructors: Instructor[] = [
  {
    id: 'bianca-wise',
    name: 'Bianca Wise',
    specialty: 'Yoga & Mindfulness',
    bio: '15+ years of teaching experience',
    fullBio: 'Bianca is a renowned yoga instructor with over 15 years of experience teaching mindfulness and yoga practices. She has trained thousands of students worldwide and specializes in creating accessible yoga programs for all skill levels.',
    image: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=500&fit=crop&crop=face',
    classes: 120,
    students: 45000,
    rating: 4.9,
    experience: '15+ years',
    certifications: ['RYT-500', 'E-RYT 200', 'Meditation Certified'],
    socialLinks: {
      instagram: 'https://instagram.com',
      youtube: 'https://youtube.com',
    },
    categories: ['Yoga', 'Meditation', 'Mindfulness'],
  },
  {
    id: 'jake-smith',
    name: 'Jake Smith',
    specialty: 'Strength & HIIT',
    bio: 'Certified personal trainer',
    fullBio: 'Jake is a certified personal trainer specializing in high-intensity interval training and strength conditioning. His dynamic teaching style and motivating energy have helped countless clients achieve their fitness goals.',
    image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=500&fit=crop&crop=face',
    classes: 85,
    students: 32000,
    rating: 4.8,
    experience: '10+ years',
    certifications: ['NASM-CPT', 'CrossFit Level 2', 'TRX Certified'],
    socialLinks: {
      instagram: 'https://instagram.com',
      youtube: 'https://youtube.com',
    },
    categories: ['Fitness', 'HIIT', 'Strength'],
  },
  {
    id: 'laura-chen',
    name: 'Laura Chen',
    specialty: 'Pilates & Barre',
    bio: 'Former professional dancer',
    fullBio: 'Laura brings her background as a professional dancer to her Pilates and Barre classes. Her graceful approach to movement and attention to form helps students develop core strength and flexibility while feeling empowered.',
    image: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=500&fit=crop&crop=face',
    classes: 95,
    students: 28000,
    rating: 4.9,
    experience: '12+ years',
    certifications: ['Balanced Body Pilates', 'Barre Certified', 'Dance Movement Therapy'],
    socialLinks: {
      instagram: 'https://instagram.com',
      website: 'https://laurachen.com',
    },
    categories: ['Pilates', 'Barre', 'Dance'],
  },
  {
    id: 'louis-chandler',
    name: 'Louis Chandler',
    specialty: 'Fitness & Mobility',
    bio: 'Sports medicine specialist',
    fullBio: 'Dr. Louis Chandler combines his expertise in sports medicine with practical fitness training. His classes focus on injury prevention, mobility enhancement, and sustainable fitness practices for long-term health.',
    image: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=500&fit=crop&crop=face',
    classes: 72,
    students: 18000,
    rating: 4.7,
    experience: '8+ years',
    certifications: ['DPT', 'CSCS', 'FMS Certified'],
    socialLinks: {
      instagram: 'https://instagram.com',
      youtube: 'https://youtube.com',
    },
    categories: ['Fitness', 'Mobility', 'Recovery'],
  },
  {
    id: 'sarah-mitchell',
    name: 'Sarah Mitchell',
    specialty: 'Vinyasa & Power Yoga',
    bio: 'Award-winning yoga educator',
    fullBio: 'Sarah is an award-winning yoga educator known for her creative sequencing and ability to make advanced practices accessible. She has led teacher trainings globally and authored two bestselling yoga books.',
    image: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=500&fit=crop&crop=face',
    classes: 150,
    students: 62000,
    rating: 4.9,
    experience: '18+ years',
    certifications: ['E-RYT 500', 'YACEP', 'Yoga Therapy Certified'],
    socialLinks: {
      instagram: 'https://instagram.com',
      youtube: 'https://youtube.com',
      website: 'https://sarahmitchell.com',
    },
    categories: ['Yoga', 'Vinyasa', 'Power Yoga'],
  },
  {
    id: 'james-chen',
    name: 'Dr. James Chen',
    specialty: 'Nutrition & Wellness',
    bio: 'Holistic health expert',
    fullBio: 'Dr. James Chen is a holistic health expert with a doctorate in nutritional science. He integrates Eastern and Western approaches to wellness, helping students understand the connection between nutrition, mindfulness, and overall health.',
    image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&h=500&fit=crop&crop=face',
    classes: 68,
    students: 35000,
    rating: 4.8,
    experience: '14+ years',
    certifications: ['PhD Nutrition', 'CNS', 'Integrative Health Coach'],
    socialLinks: {
      instagram: 'https://instagram.com',
      youtube: 'https://youtube.com',
    },
    categories: ['Nutrition', 'Wellness', 'Mindfulness'],
  },
  {
    id: 'emma-rodriguez',
    name: 'Emma Rodriguez',
    specialty: 'Meditation & Breathwork',
    bio: 'Mindfulness coach & author',
    fullBio: 'Emma is a certified meditation instructor and bestselling author specializing in breathwork and stress management. Her calming presence and science-backed techniques have helped thousands find inner peace and mental clarity.',
    image: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&h=500&fit=crop&crop=face',
    classes: 88,
    students: 41000,
    rating: 4.9,
    experience: '11+ years',
    certifications: ['CMT', 'Breathwork Facilitator', 'MBSR Certified'],
    socialLinks: {
      instagram: 'https://instagram.com',
      website: 'https://emmarodriguez.com',
    },
    categories: ['Meditation', 'Breathwork', 'Mindfulness'],
  },
  {
    id: 'michael-brown',
    name: 'Dr. Michael Brown',
    specialty: 'Sleep & Recovery',
    bio: 'Sleep science researcher',
    fullBio: 'Dr. Michael Brown is a leading sleep science researcher who translates complex research into practical strategies for better rest. His courses on sleep optimization have helped thousands improve their sleep quality and overall wellbeing.',
    image: 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=400&h=500&fit=crop&crop=face',
    classes: 45,
    students: 52000,
    rating: 4.9,
    experience: '16+ years',
    certifications: ['PhD Sleep Medicine', 'Board Certified Sleep Specialist'],
    socialLinks: {
      instagram: 'https://instagram.com',
      youtube: 'https://youtube.com',
    },
    categories: ['Sleep', 'Recovery', 'Wellness'],
  },
];

export const getInstructorById = (id: string): Instructor | undefined => {
  return instructors.find((instructor) => instructor.id === id);
};

export const getInstructorsByCategory = (category: string): Instructor[] => {
  return instructors.filter((instructor) =>
    instructor.categories.some((cat) => cat.toLowerCase() === category.toLowerCase())
  );
};
