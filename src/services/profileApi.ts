import { apiRequestDetailed, getStoredAdminToken } from './apiClient.ts';
import {
  fetchPublicLmsCatalog,
  fetchStudentDashboard,
  getStoredStudentProfile,
  getStoredStudentToken,
  isDemoStudentSession,
} from './lmsApi.ts';
import { tx } from '../i18n/i18nService.ts';
import { extractUsernameFromEmail, normalizeProfileUsername } from '../utils/profileUsername.ts';

export interface InstructorProfileCourse {
  id: string;
  ownerId: string;
  courseId: string;
  title: string;
  description: string;
  semester: string;
  joinCode: string;
  coverTheme: string;
  enrollmentMode: string;
  status: string;
  enrolledCount: number;
  itemCount: number;
  avgRating: number | null;
  totalReviews: number;
  createdAt: string;
  updatedAt: string;
}

export interface InstructorProfileResponse {
  ok: true;
  profile: {
    id: string;
    username: string;
    fullName: string;
    avatarUrl: string;
    role: 'OFFICIAL' | 'DEMO';
    createdAt: string;
    isOwner: boolean;
  };
  stats: {
    publishedCourses: number;
    totalEnrolledStudents: number;
    totalCourses: number;
  };
  courses: InstructorProfileCourse[];
}

export interface StudentProfileCourse {
  id: string;
  ownerId: string;
  courseId: string;
  title: string;
  description: string;
  semester: string;
  joinCode: string;
  coverTheme: string;
  status: string;
  enrolledAt: string;
  lastAccessedAt: string;
  instructorName: string;
  instructorUsername: string;
  totalItems: number;
  completedItems: number;
  percent: number;
  avgQuizScore: number | null;
}

export interface StudentProfileResponse {
  ok: true;
  profile: {
    id: string;
    username: string;
    fullName: string;
    studentCode: string;
    className: string;
    avatarUrl: string;
    createdAt: string;
    isOwner: boolean;
    email: string;
  };
  stats: {
    enrolledCount: number;
    inProgressCount: number;
    completedCount: number;
    notStartedCount: number;
    totalItems: number;
    completedItems: number;
    overallPercent: number;
  };
  enrolledCourses: StudentProfileCourse[];
}

export async function fetchInstructorProfile(
  rawUsername: string,
): Promise<InstructorProfileResponse | { ok: false; error: string; status?: number }> {
  const username = normalizeProfileUsername(rawUsername);
  if (!username) {
    return { ok: false, error: 'Invalid username', status: 400 };
  }

  const adminToken = getStoredAdminToken();
  const headers: Record<string, string> = adminToken
    ? { Authorization: `Bearer ${adminToken}`, 'X-Admin-Token': adminToken }
    : {};

  const res = await apiRequestDetailed<InstructorProfileResponse>(
    `/profiles.php?action=instructor&username=${encodeURIComponent(username)}`,
    { method: 'GET', headers },
  );

  if (res.ok && res.data?.ok) {
    return res.data;
  }

  // Fallback for Demo Instructor when offline or running in pure local demo mode
  if (username === 'demo' || username === 'demo_instructor') {
    const catalog = await fetchPublicLmsCatalog();
    const courses: InstructorProfileCourse[] = catalog.map((c) => ({
      id: c.id,
      ownerId: c.ownerId || 'DEMO_INSTRUCTOR',
      courseId: c.courseId || '',
      title: c.title,
      description: c.description || '',
      semester: c.semester || '',
      joinCode: c.joinCode,
      coverTheme: c.coverTheme || 'ocean-indigo',
      enrollmentMode: c.enrollmentMode || 'OPEN_CODE',
      status: c.status || 'PUBLISHED',
      enrolledCount: c.studentsCount || 0,
      itemCount: c.itemsCount || 0,
      avgRating: c.averageRating ?? null,
      totalReviews: c.reviewsCount ?? 0,
      createdAt: c.createdAt || '',
      updatedAt: c.updatedAt || '',
    }));
    const totalStudents = courses.reduce((sum, c) => sum + c.enrolledCount, 0);
    return {
      ok: true,
      profile: {
        id: 'DEMO_INSTRUCTOR',
        username: 'demo',
        fullName: tx({ vi: 'Giảng viên Demo', en: 'Demo Instructor', zh: '演示教师' }),
        avatarUrl: '',
        role: 'DEMO',
        createdAt: '',
        isOwner: Boolean(adminToken),
      },
      stats: {
        publishedCourses: courses.length,
        totalEnrolledStudents: totalStudents,
        totalCourses: courses.length,
      },
      courses,
    };
  }

  return {
    ok: false,
    error: res.error || 'Not found',
    status: res.status,
  };
}

export async function fetchStudentProfile(
  rawUsername: string,
): Promise<StudentProfileResponse | { ok: false; error: string; status?: number }> {
  const username = normalizeProfileUsername(rawUsername);
  if (!username) {
    return { ok: false, error: 'Invalid username', status: 400 };
  }

  const storedStudent = getStoredStudentProfile();
  const storedUsername = extractUsernameFromEmail(storedStudent?.email);

  // Demo student session uses local demo store directly
  if (isDemoStudentSession() && storedStudent && (username === storedUsername || username === 'demo' || username === 'sinhvien.demo')) {
    const dash = await fetchStudentDashboard();
    const courses: StudentProfileCourse[] = (dash?.classes || []).map((c) => ({
      id: c.id,
      ownerId: c.ownerId,
      courseId: c.courseId,
      title: c.title,
      description: c.description || '',
      semester: c.semester || '',
      joinCode: c.joinCode,
      coverTheme: c.coverTheme || 'ocean-indigo',
      status: c.status || 'PUBLISHED',
      enrolledAt: c.enrolledAt || '',
      lastAccessedAt: c.lastAccessedAt || '',
      instructorName: 'VNEconomics Demo',
      instructorUsername: 'demo',
      totalItems: c.totalItems || 0,
      completedItems: c.completedItems || 0,
      percent: c.completionPercent || 0,
      avgQuizScore:
        c.avgQuizPercent !== null && c.avgQuizPercent !== undefined
          ? Math.round((c.avgQuizPercent / 10) * 10) / 10
          : null,
    }));

    const completedCount = courses.filter((c) => c.totalItems > 0 && c.completedItems >= c.totalItems).length;
    const inProgressCount = courses.filter((c) => c.completedItems > 0 && c.completedItems < c.totalItems).length;
    const notStartedCount = courses.filter((c) => c.completedItems === 0).length;
    const totalItems = courses.reduce((s, c) => s + c.totalItems, 0);
    const completedItems = courses.reduce((s, c) => s + c.completedItems, 0);

    return {
      ok: true,
      profile: {
        id: storedStudent.id,
        username: storedUsername || 'sinhvien.demo',
        fullName: storedStudent.fullName,
        studentCode: storedStudent.studentCode,
        className: storedStudent.className,
        avatarUrl: storedStudent.avatarUrl || '',
        createdAt: '',
        isOwner: true,
        email: storedStudent.email,
      },
      stats: {
        enrolledCount: courses.length,
        inProgressCount,
        completedCount,
        notStartedCount,
        totalItems,
        completedItems,
        overallPercent: totalItems > 0 ? Math.min(100, Math.round((completedItems / totalItems) * 100)) : 0,
      },
      enrolledCourses: courses,
    };
  }

  const studentToken = getStoredStudentToken();
  const headers: Record<string, string> = studentToken ? { 'X-Student-Token': studentToken } : {};

  const res = await apiRequestDetailed<StudentProfileResponse>(
    `/profiles.php?action=student&username=${encodeURIComponent(username)}`,
    { method: 'GET', headers },
  );

  if (res.ok && res.data?.ok) {
    return res.data;
  }

  return {
    ok: false,
    error: res.error || 'Not found',
    status: res.status,
  };
}
