/** Team shown on the About carousel and the Our Team page (content from the design). */
export const teamMembers = [
    { id: 1, name: 'Marvin Joner', role: 'Bakery Worker' },
    { id: 2, name: 'Patricia Woodrum', role: 'Staff Worker' },
    { id: 3, name: 'Hannaz Stone', role: 'Shop Worker' },
    { id: 4, name: 'Elina James', role: 'Bakery Worker' },
    { id: 5, name: 'Kevin Andrew', role: 'Staff Worker' },
    { id: 6, name: 'Lauren Trout', role: 'Shop Worker' },
].map((member) => ({
    ...member,
    image: `/assets/frontend/team/member-${member.id}.jpg`,
}));
