<template>
  <div class="container">
    <header>
      <div class="logo">
        <img src="LOGO.png" alt="Bluedit Logo">
      </div>
      <input type="text" class="search-bar" placeholder="Search a question, article, or member...">
      <div class="profile-icons">
        <span class="icon notifications">🔔</span>
        <span class="icon messages">✉️</span>
        <span class="icon profile-picture">
          <img src="la_fille.jpg" alt="Profile Picture">
        </span>
      </div>
    </header>

    <div class="profile-section">
      <div class="profile-card">
        <div class="profile-info">
          <img src="la_fille.jpg" alt="Profile Picture" class="profile-avatar">
          <div class="profile-details">
            <h2>{{ profile.name }}</h2>
            <p>{{ profile.bio }}</p>
            <div class="follow-info">
              <span>{{ profile.followers }} Follower</span> | <span>{{ profile.following }} suivi(e)s</span>
            </div>
          </div>
          <button class="edit-profile" @click="editProfile">Edit Your Profile</button>
        </div>
      </div>
    </div>

    <div class="navigation">
      <button class="button-23" role="button" @click="showPublications">My Publications</button>
      <button class="button-23" role="button" @click="showHomePage">Home Page</button>
      <button id="friends-list-btn" class="button-23" role="button" @click="showFriendsList">Friends List</button>
    </div>

    <main id="main-content">
      <div v-if="activeSection === 'posts'">
        <div v-for="(post, index) in posts" :key="index" class="post">
          <div class="post-header">
            <span class="username">{{ post.username }}</span>
            <span class="post-date">{{ post.date }}</span>
          </div>
          <p>{{ post.content }}</p>
          <img v-if="post.image" :src="post.image" alt="Post Image" class="post-image">
          <div class="post-footer">
            <span>{{ post.comments }} comments</span>
            <span>{{ post.likes }} likes</span>
          </div>
        </div>
      </div>

      <div v-if="activeSection === 'friends'" class="friends-list">
        <div v-for="(friend, index) in friends" :key="index" class="friend-card">
          <img :src="friend.avatar" alt="Friend's Profile Picture" class="friend-avatar">
          <div class="friend-details">
            <h3>{{ friend.name }}</h3>
            <p>{{ friend.bio }}</p>
            <div class="follow-info">
              <span>{{ friend.followers }} Follower</span> | <span>{{ friend.following }} suivi(e)s</span>
            </div>
            <button class="remove-friend-btn" @click="removeFriend(index)">Retirer follower</button>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
export default {
  data() {
    return {
      profile: {
        name: 'John Doe',
        bio: 'La bio sera ici !',
        followers: 1,
        following: 4
      },
      posts: [
        {
          username: 'jane doe',
          date: '23 sept 2056',
          content: 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum accusantium, velit quisquam at...',
          comments: 3,
          likes: 17
        },
        {
          username: 'jane doe2',
          date: '23 sept 2056',
          content: 'Hello world 🎉🐄🎶! I love Milka ❤️❤️❤️❤️❤️',
          image: 'chocolat-milka.jpg',
          comments: 3,
          likes: 17
        }
      ],
      friends: [
        {
          name: 'John Doe admin',
          bio: 'La bio sera ici !',
          followers: 1,
          following: 4,
          avatar: 'la_fille.jpg'
        },
        {
          name: 'John Doe',
          bio: 'La bio sera ici !',
          followers: 1,
          following: 4,
          avatar: 'la_fille.jpg'
        }
      ],
      activeSection: 'posts' // 'posts' ou 'friends'
    };
  },
  methods: {
    editProfile() {
      alert('Edit Profile clicked');
    },
    showPublications() {
      this.activeSection = 'posts';
    },
    showHomePage() {
      alert('Home Page clicked');
    },
    showFriendsList() {
      this.activeSection = 'friends';
    },
    removeFriend(index) {
      this.friends.splice(index, 1);
    }
  }
};
</script>

<style scoped>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border: 1px solid #ddd;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background-color: #2f2f9e;
    color: white;
}

.logo {
    font-size: 24px;
    font-weight: bold;
}
.icon {
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e9ecef;
    color: #343a40;
    font-weight: bold;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.icon:hover {
    background-color: #343a40;
    color: white;
}
.icon:hover {
    background-color: #343a40;
    color: white;
}
.search-bar {
    flex: 1;
    margin: 0 15px;
    padding: 8px;
    border: none;
    border-radius: 4px;
}

.profile-section {
    padding: 20px;
    border-bottom: 1px solid #ddd;
    display: flex;
    justify-content: center;
    align-items: center;
}

.profile-card {
    display: flex;
    align-items: center;
    width: 100%;
}

.profile-info {
    display: flex;
    align-items: center;
    flex: 1;
    gap: 20px;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
}

.profile-icons {
    display: flex;
    gap: 15px;
    align-items: center;
}

.profile-details {
    flex: 1;
}

.profile-details h2 {
    margin: 0 0 10px 0;
}

.follow-info {
    color: #666;
    margin: 10px 0;
}

.edit-profile {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    background-color: #2f2f9e;
    color: white;
    cursor: pointer;
    align-self: center;
}

button {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    background-color: #2f2f9e;
    color: white;
    cursor: pointer;
}

.button-23 {
  background-color: #FFFFFF;
  border: 1px solid #222222;
  border-radius: 8px;
  box-sizing: border-box;
  color: #222222;
  cursor: pointer;
  display: inline-block;
  font-family: Circular,-apple-system,BlinkMacSystemFont,Roboto,"Helvetica Neue",sans-serif;
  font-size: 16px;
  font-weight: 600;
  line-height: 20px;
  margin: 0 10px;
  outline: none;
  padding: 13px 23px;
  position: relative;
  text-align: center;
  text-decoration: none;
  touch-action: manipulation;
  transition: box-shadow .2s,-ms-transform .1s,-webkit-transform .1s,transform .1s;
  user-select: none;
  -webkit-user-select: none;
  width: auto;
}

.button-23:focus-visible {
  box-shadow: #222222 0 0 0 2px, rgba(255, 255, 255, 0.8) 0 0 0 4px;
  transition: box-shadow .2s;
}

.button-23:active {
  background-color: #513fdf;
  border-color: #000000;
  transform: scale(.96);
}

.button-23:disabled {
  border-color: #DDDDDD;
  color: #DDDDDD;
  cursor: not-allowed;
  opacity: 1;
}

.navigation {
    display: flex;
    justify-content: center;
    background-color: #f8f8f8;
    padding: 10px 0;
    gap: 57px;
    border-bottom: 1px solid #ddd;
}

main {
    padding: 20px;
}

.post {
    background: #fff;
    margin-bottom: 20px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.post-header {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #666;
}

.post-footer {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
    font-size: 14px;
    color: #666;
}

.post-image {
    max-width: 100%;
    margin-top: 10px;
    border-radius: 8px;
}

.friends-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-top: 20px;
}

.friend-card {
    display: flex;
    align-items: center;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fff;
}

.friend-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    margin-right: 15px;
}

.friend-details {
    flex: 1;
}

.remove-friend-btn {
    padding: 10px 15px;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.remove-friend-btn:hover {
    background-color: #b02a37;
}

</style>