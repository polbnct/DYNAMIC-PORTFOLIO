document.addEventListener('alpine:init', () => {
    Alpine.data('homeManager', () => ({
        auth: false,
        about: [],
        skills: [],
        editAboutOpen: false,
        editSkillsOpen: false,
        tempAbout: [],
        newSkill: '',
        
        init() { this.fetchData(); },
        
        fetchData() {
            fetch('core/api.php?action=get_home').then(r => r.json()).then(data => {
                this.about = data.about;
                this.skills = data.skills;
                this.auth = data.auth;
            });
        },
        openAboutModal() {
            this.tempAbout = [...this.about];
            this.editAboutOpen = true;
        },
        addParagraph() {
            this.tempAbout.push(''); 
        },
        removeParagraph(index) {
            this.tempAbout.splice(index, 1);
        },
        saveAbout() {
            const payload = { 
                paragraphs: JSON.parse(JSON.stringify(this.tempAbout)) 
            };

            fetch('core/api.php?action=update_about', { 
                method: 'POST', 
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload) 
            })
            .then(response => response.json())
            .then(data => { 
                if (data.success) {
                    this.fetchData(); 
                    this.editAboutOpen = false; 
                } else {
                    alert("Error saving: " + (data.error || "Unknown error"));
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert("Failed to connect to server.");
            });
        },
        addSkill() {
            if(!this.newSkill) return;
            fetch('core/api.php?action=add_skill', { 
                method: 'POST', body: JSON.stringify({ name: this.newSkill }) 
            }).then(() => { this.fetchData(); this.newSkill = ''; });
        },
        updateSkill(id, newName) {
            fetch('core/api.php?action=update_skill', { 
                method: 'POST', 
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id, name: newName }) 
            })
            .then(() => console.log('Skill updated'));
        },
        removeSkill(id) {
            fetch('core/api.php?action=delete_skill', { 
                method: 'POST', body: JSON.stringify({ id: id }) 
            }).then(() => this.fetchData());
        }
    }));

    Alpine.data('projectsManager', () => ({
        auth: false, projects: [], modalOpen: false,
        form: { id: null, title: '', description: '', technologies: '', link: '#' },
        
        init() { this.loadProjects(); },
        
        loadProjects() {
            fetch('core/api.php?action=get_projects').then(r => r.json()).then(data => { 
                this.projects = data.projects; this.auth = data.auth;
            });
        },
        openModal(project = null) {
            this.form = project ? { ...project } : { id: null, title: '', description: '', technologies: '', link: '#' };
            if(this.$refs.fileInput) this.$refs.fileInput.value = '';
            this.modalOpen = true;
        },
        saveProject() {
            const formData = new FormData();
            if(this.form.id) formData.append('id', this.form.id);
            formData.append('title', this.form.title);
            formData.append('description', this.form.description);
            formData.append('technologies', this.form.technologies);
            formData.append('link', this.form.link);
            if(this.$refs.fileInput && this.$refs.fileInput.files.length > 0) {
                formData.append('image', this.$refs.fileInput.files[0]);
            }
            fetch('core/api.php?action=save_project', { method: 'POST', body: formData })
                .then(() => { this.loadProjects(); this.modalOpen = false; });
        },
        deleteProject(id) {
            if(!confirm('Delete?')) return;
            fetch('core/api.php?action=delete_project', { method: 'POST', body: JSON.stringify({ id: id }) })
                .then(() => this.loadProjects());
        }
    }));

    Alpine.data('certificationsManager', () => ({
        auth: false, certs: [], modalOpen: false,
        form: { id: null, title: '', issuer: '', date_issued: '', credential_id: '', description: '' },
        
        init() { this.loadCerts(); },
        
        loadCerts() {
            fetch('core/api.php?action=get_certs').then(r => r.json()).then(data => { 
                this.certs = data.certifications; this.auth = data.auth;
            });
        },
        openModal(cert = null) {
            this.form = cert ? { ...cert } : { id: null, title: '', issuer: '', date_issued: '', credential_id: '', description: '' };
            if(this.$refs.fileInput) this.$refs.fileInput.value = '';
            this.modalOpen = true;
        },
        saveCert() {
            const formData = new FormData();
            if(this.form.id) formData.append('id', this.form.id);
            formData.append('title', this.form.title);
            formData.append('issuer', this.form.issuer);
            formData.append('date_issued', this.form.date_issued);
            formData.append('credential_id', this.form.credential_id);
            formData.append('description', this.form.description);
            if(this.$refs.fileInput && this.$refs.fileInput.files.length > 0) {
                formData.append('image', this.$refs.fileInput.files[0]);
            }
            fetch('core/api.php?action=save_cert', { method: 'POST', body: formData })
                .then(() => { this.loadCerts(); this.modalOpen = false; });
        },
        deleteCert(id) {
            if(!confirm('Delete?')) return;
            fetch('core/api.php?action=delete_cert', { method: 'POST', body: JSON.stringify({ id: id }) })
                .then(() => this.loadCerts());
        }
    }));
});
