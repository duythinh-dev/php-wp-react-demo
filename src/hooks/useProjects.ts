import { useEffect, useState } from 'react';
import { getProjects } from '../services/project.service';
import type { Project } from '../types/project';
import type { ProjectsResponse } from '../types/project';

/** Fetches filtered data and aborts any obsolete in-flight request. */
export function useProjects(search: string, category: string, page: number) {
  const [projects, setProjects] = useState<Project[]>([]);
	const [meta, setMeta] = useState<ProjectsResponse['meta']>({ page: 1, perPage: 9, total: 0, totalPages: 0 });
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    const controller = new AbortController();
    setLoading(true);
    setError('');
    const timer = window.setTimeout(() => {
		getProjects(search, category, page, controller.signal)
			.then((result) => { setProjects(result.data); setMeta(result.meta); })
        .catch((reason: Error) => { if (reason.name !== 'AbortError') setError(reason.message); })
        .finally(() => { if (!controller.signal.aborted) setLoading(false); });
    }, 250);
    return () => { controller.abort(); window.clearTimeout(timer); };
	}, [search, category, page]);

	return { projects, meta, loading, error };
}
