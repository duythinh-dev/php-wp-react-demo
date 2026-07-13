import { useState } from 'react';
import { useProjects } from '../hooks/useProjects';
import { ProjectCard } from './ProjectCard';

/** The sole React island: filters and a progressively updated project grid. */
export function ProjectFilter() {
  const [search, setSearch] = useState('');
  const [category, setCategory] = useState('');
	const [page, setPage] = useState(1);
  const { projects, meta, loading, error } = useProjects(search, category, page);
  const categories = window.projectFilterConfig?.categories ?? [];
	const updateSearch = (value: string) => { setSearch(value); setPage(1); };
	const updateCategory = (value: string) => { setCategory(value); setPage(1); };

  return (
    <section className="project-filter" aria-busy={loading}>
      <div className="project-filter__controls">
        <label>
          Search projects
			<input type="search" value={search} onChange={(event) => updateSearch(event.target.value)} placeholder="Search by keyword" />
        </label>
        <label>
          Category
			<select value={category} onChange={(event) => updateCategory(event.target.value)}>
            <option value="">All categories</option>
            {categories.map((item) => <option key={item.slug} value={item.slug}>{item.name}</option>)}
          </select>
        </label>
      </div>
      {loading && <p>Loading projects...</p>}
      {error && <p role="alert">{error}</p>}
      {!loading && !error && projects.length === 0 && <p>No projects match your filters.</p>}
      {!loading && <div className="project-grid">{projects.map((project) => <ProjectCard key={project.id} project={project} />)}</div>}
		{!loading && !error && meta.totalPages > 1 && <nav className="project-pagination" aria-label="Project pages"><button type="button" onClick={() => setPage(page - 1)} disabled={page === 1}>Previous</button><span>Page {meta.page} of {meta.totalPages}</span><button type="button" onClick={() => setPage(page + 1)} disabled={page === meta.totalPages}>Next</button></nav>}
    </section>
  );
}
