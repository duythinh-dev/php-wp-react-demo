import type { ProjectFilterConfig, ProjectsResponse } from '../types/project';

declare global {
  interface Window {
    projectFilterConfig?: ProjectFilterConfig;
  }
}

/** Service boundary for the public Project REST endpoint. */
export async function getProjects(search = '', category = '', page = 1, signal?: AbortSignal): Promise<ProjectsResponse> {
  const url = new URL(window.projectFilterConfig?.apiUrl ?? '/wp-json/theme/v1/projects', window.location.origin);
  if (search) url.searchParams.set('search', search);
	if (category) url.searchParams.set('category', category);
	url.searchParams.set('page', String(page));
  const response = await fetch(url, { headers: { Accept: 'application/json' }, signal });
  if (!response.ok) throw new Error('Projects could not be loaded. Please try again.');
  return response.json() as Promise<ProjectsResponse>;
}
