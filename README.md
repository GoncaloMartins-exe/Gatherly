# Gatherly
## LBAW 2025 Project

---

### Description
**Gatherly** aims to be a simple, collaborative, and accessible web platform for **managing** public and private **events**. It empowers users to easily **create**, **share**, and **participate** in events, while offering organizers intuitive tools to **manage participants and interactions**. The vision is to simplify event planning and foster meaningful connections.

### Usage
To deploy the application using the production database, execute the following Docker command to pull and start the image from the group's GitLab Container Registry:

```bash
docker run -d --name lbaw25101 -p 8000:80 gitlab.up.pt:5050/lbaw/lbaw2526/lbaw25101
```

The application will then be available at `http://localhost:8000`

### Credentials
The following test accounts are available in the application:

| Type          | Username  | Password |
| ------------- | --------- | -------- |
| Administrator | alice@gatherly.app    | password |
| Event Organizer | bob@gatherly.app  | password |
| Regular User   | ricardo@example.com     | password |

### Authors 
- Gonçalo Martins, up202306967@up.pt
- Henrique Vilarinho, up202307037@up.pt
- João Sousa, up202304607@up.pt
- Pedro Marques, up202306326@up.pt