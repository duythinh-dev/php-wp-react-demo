export interface ProjectCategory {
  name: string;
  slug: string;
}

export interface Project {
  id: number;
  title: string;
  url: string;
  image: string | null;
  client: string;
  description: string;
  categories: ProjectCategory[];
}
export interface ProjectsResponse {
  data: Project[];
  meta: { page: number; perPage: number; total: number; totalPages: number };
}

export interface ProjectFilterConfig {
  apiUrl: string;
  categories: ProjectCategory[];
}
