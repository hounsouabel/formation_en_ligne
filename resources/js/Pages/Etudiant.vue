<script setup>
import StudentVideoPlayer from '../Pages/VideoPlayer/StudentVideoPlayer.vue';

const currentVideo = {
  url: 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
  title: 'Introduction au cours',
  course: 'Développement Web Avancé'
};
</script>

<template>
  <div class="student-view">
    <br><br><br>
    <StudentVideoPlayer 
      :video-url="currentVideo.url"
      :video-title="currentVideo.title"
      :course-info="currentVideo.course"
    />
  </div>
</template>