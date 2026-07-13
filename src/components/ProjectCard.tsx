import type { Project } from '../types/project';

/** A reusable summary card for an individual API result. */
export function ProjectCard({ project }: { project: Project }) {
  return <article className="project-card">
		<a className="project-card__image" href={project.url} aria-label={project.title}>{project.image ? <img src={project.image} alt="" /> : <span className="project-card__placeholder" />}</a>
    <div className="project-card__body"><p className="project-card__categories">{project.categories.map((item) => item.name).join(' · ')}</p><h3><a href={project.url}>{project.title}</a></h3>{project.client && <p className="project-card__client">{project.client}</p>}<p className="project-card__excerpt">{project.description}</p></div>
  </article>;
}
