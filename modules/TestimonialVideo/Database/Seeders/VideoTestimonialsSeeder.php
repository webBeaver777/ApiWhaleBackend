<?php

namespace Modules\TestimonialVideo\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\TestimonialVideo\Models\VideoTestimonial;

class VideoTestimonialsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('video_testimonials')->truncate();
        $jsonData = '[
  {
    "id": 30,
    "title": "My life has been turned upside down with Metaforce.",
    "description": "Metaforce testimonial by Lindy Shirries.",
    "creator_id": 1,
    "person_name": "Lindy Shirries",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/lky30gCn3vY",
    "priority": 1,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_1.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_1.png",
    "created_at": "2023-11-16 12:26:34",
    "updated_at": "2023-11-16 12:26:34"
  },
  {
    "id": 31,
    "title": "Thanks to Metaforce, my life has become completely different.",
    "description": "Metaforce testimonial by Isaac Joshua Chiroma.",
    "creator_id": 1,
    "person_name": "Isaac Joshua Chiroma",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/hEnBGa88rqY",
    "priority": 1,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_2.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_2.png",
    "created_at": "2023-11-16 12:26:43",
    "updated_at": "2023-11-16 12:26:43"
  },
  {
    "id": 32,
    "title": "I never expected Metaforce to have such an impact on my life.",
    "description": "Metaforce testimonial by Mulalo.",
    "creator_id": 1,
    "person_name": "Mulalo",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/_tD1zLijM3I",
    "priority": 1,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_3.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_3.png",
    "created_at": "2023-11-16 12:26:50",
    "updated_at": "2023-11-16 12:26:50"
  },
  {
    "id": 33,
    "title": "Metaforce has become the key to change in my life.",
    "description": "Metaforce testimonial by Faheem Yaseen.",
    "creator_id": 1,
    "person_name": "Faheem Yaseen",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/twciaIo4xEk",
    "priority": 1,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_4.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_4.png",
    "created_at": "2023-11-16 12:26:54",
    "updated_at": "2023-11-16 12:26:54"
  },
  {
    "id": 34,
    "title": "The metamorphosis of my life began with Metaforce.",
    "description": "Metaforce testimonial by Johnmary.",
    "creator_id": 1,
    "person_name": "Johnmary",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/dqSHWISZZhc",
    "priority": 1,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_5.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_5.png",
    "created_at": "2023-11-16 12:26:56",
    "updated_at": "2023-11-16 12:26:56"
  },
  {
    "id": 35,
    "title": "My days have become brighter and richer thanks to Metaforce.",
    "description": "Metaforce testimonial by Ruth.",
    "creator_id": 1,
    "person_name": "Ruth",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/s1qLOHmtzno",
    "priority": 1,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_6.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_6.png",
    "created_at": "2023-11-16 12:26:57",
    "updated_at": "2023-11-16 12:26:57"
  },
  {
    "id": 36,
    "title": "Metaforce has become a source of inspiration for dramatic changes in my life.",
    "description": "Metaforce has become a source of inspiration for dramatic changes in my life.",
    "creator_id": 1,
    "person_name": "Sandro Flora",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/xdhg-9aUGiw",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_7.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_7.png",
    "created_at": "2023-11-16 12:27:00",
    "updated_at": "2023-11-16 12:27:00"
  },
  {
    "id": 37,
    "title": "Every day I understand more and more how Metaforce changes my life.",
    "description": "Every day I understand more and more how Metaforce changes my life.",
    "creator_id": 1,
    "person_name": "Yanto",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/C2OWXNpXNUo",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_8.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_8.png",
    "created_at": "2023-11-16 12:27:02",
    "updated_at": "2023-11-16 12:27:02"
  },
  {
    "id": 38,
    "title": "I can`t believe how much Metaforce has changed my lifestyle.",
    "description": "I can`t believe how much Metaforce has changed my lifestyle.",
    "creator_id": 1,
    "person_name": "Saleem",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/d8Z50m7BL1k",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_9.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_9.png",
    "created_at": "2023-11-16 12:27:05",
    "updated_at": "2023-11-16 12:27:05"
  },
  {
    "id": 39,
    "title": "Metaforce was the guiding light that changed my life.",
    "description": "Metaforce was the guiding light that changed my life.",
    "creator_id": 1,
    "person_name": "Bio Soiong",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/cJz-PafcyjE",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_10.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_10.png",
    "created_at": "2023-11-16 12:27:07",
    "updated_at": "2023-11-16 12:27:07"
  },
  {
    "id": 40,
    "title": "My life has become more exciting and interesting since meeting Metaforce.",
    "description": "My life has become more exciting and interesting since meeting Metaforce.",
    "creator_id": 1,
    "person_name": "Akhmat Adam",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/vKDn8PCVI9k",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_11.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_11.png",
    "created_at": "2023-11-16 12:27:10",
    "updated_at": "2023-11-16 12:27:10"
  },
  {
    "id": 41,
    "title": "Thanks to Metaforce, I opened new horizons for myself.",
    "description": "Thanks to Metaforce, I opened new horizons for myself.",
    "creator_id": 1,
    "person_name": "Irfan Rohyana",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/sJm0kTUfeZo",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_12.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_12.png",
    "created_at": "2023-11-16 12:27:11",
    "updated_at": "2023-11-16 12:27:11"
  },
  {
    "id": 42,
    "title": "Metaforce brought to my life the changes that I dreamed about.",
    "description": "Metaforce brought to my life the changes that I dreamed about.",
    "creator_id": 1,
    "person_name": "Alexey",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/VBUXWW2Llw8",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_13.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_13.png",
    "created_at": "2023-11-16 12:27:13",
    "updated_at": "2023-11-16 12:27:13"
  },
  {
    "id": 43,
    "title": "Metaforce was the catalyst for change in my life.",
    "description": "Metaforce was the catalyst for change in my life.",
    "creator_id": 1,
    "person_name": "Chukwuma Beatrice",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/x_ij5U-p7sI",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_14.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_14.png",
    "created_at": "2023-11-16 12:27:15",
    "updated_at": "2023-11-16 12:27:15"
  },
  {
    "id": 44,
    "title": "My life has been transformed by the power of Metaforce.",
    "description": "My life has been transformed by the power of Metaforce.",
    "creator_id": 1,
    "person_name": "Hayat Muhammad Hamdard",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/30_aJ3_0Ugs",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_15.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_15.png",
    "created_at": "2023-11-16 12:27:16",
    "updated_at": "2023-11-16 12:27:16"
  },
  {
    "id": 45,
    "title": "With Metaforce, my life has become richer and more meaningful.",
    "description": "With Metaforce, my life has become richer and more meaningful.",
    "creator_id": 1,
    "person_name": "Adel",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/miBu-ogC-f0",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_16.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_16.png",
    "created_at": "2023-11-16 12:27:18",
    "updated_at": "2023-11-16 12:27:18"
  },
  {
    "id": 46,
    "title": "I never cease to be amazed at how Metaforce has changed my life.",
    "description": "I never cease to be amazed at how Metaforce has changed my life.",
    "creator_id": 1,
    "person_name": "Saint Emma",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/4vwSfGsWVcQ",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_17.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_17.png",
    "created_at": "2023-11-16 12:27:19",
    "updated_at": "2023-11-16 12:27:19"
  },
  {
    "id": 47,
    "title": "Metaforce gave me strength and motivation to reach new heights.",
    "description": "Metaforce gave me strength and motivation to reach new heights.",
    "creator_id": 1,
    "person_name": "Shyam Aharwar",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/-9Dw7vDufuo",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_18.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_18.png",
    "created_at": "2023-11-16 12:27:22",
    "updated_at": "2023-11-16 12:27:22"
  },
  {
    "id": 48,
    "title": "My life has changed for the better thanks to Metaforce.",
    "description": "My life has changed for the better thanks to Metaforce.",
    "creator_id": 1,
    "person_name": "Nelly",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/-mz7BEEHXes",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_19.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_19.png",
    "created_at": "2023-11-16 12:27:24",
    "updated_at": "2023-11-16 12:27:24"
  },
  {
    "id": 49,
    "title": "Metaforce was the engine that changed my destiny.",
    "description": "Metaforce was the engine that changed my destiny.",
    "creator_id": 1,
    "person_name": "Shihan Sumon",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/FywgPS5B2pI",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_20.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_20.png",
    "created_at": "2023-11-16 12:27:26",
    "updated_at": "2023-11-16 12:27:26"
  },
  {
    "id": 50,
    "title": "My routine and views have changed since getting to know Metaforce.",
    "description": "My routine and views have changed since getting to know Metaforce.",
    "creator_id": 1,
    "person_name": "Kurra Malleswari",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/uRfk6XUsp1I",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_21.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_21.png",
    "created_at": "2023-11-16 12:27:29",
    "updated_at": "2023-11-16 12:27:29"
  },
  {
    "id": 51,
    "title": "With Metaforce, I made sense of my goals and began to move towards them.",
    "description": "With Metaforce, I made sense of my goals and began to move towards them.",
    "creator_id": 1,
    "person_name": "Mirza Akhlaque Baig",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/tpsRUNofUWM",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_22.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_22.png",
    "created_at": "2023-11-16 12:27:32",
    "updated_at": "2023-11-16 12:27:32"
  },
  {
    "id": 52,
    "title": "My life started a new chapter after the appearance of Metaforce.",
    "description": "My life started a new chapter after the appearance of Metaforce.",
    "creator_id": 1,
    "person_name": "Amina",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/PMSIsj3z-RY",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_23.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_23.png",
    "created_at": "2023-11-16 12:27:36",
    "updated_at": "2023-11-16 12:27:36"
  },
  {
    "id": 53,
    "title": "Metaforce became the compass that showed me the way to change.",
    "description": "Metaforce became the compass that showed me the way to change.",
    "creator_id": 1,
    "person_name": "Bikash Kumar Das",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/Zy3ZkIB8LQk",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_24.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_24.png",
    "created_at": "2023-11-16 12:27:38",
    "updated_at": "2023-11-16 12:27:38"
  },
  {
    "id": 54,
    "title": "I am grateful to Metaforce for what it has done for me and my life.",
    "description": "I am grateful to Metaforce for what it has done for me and my life.",
    "creator_id": 1,
    "person_name": "Ranto Marbun",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/bsfo9kExcn4",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_25.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_25.png",
    "created_at": "2023-11-16 12:27:42",
    "updated_at": "2023-11-16 12:27:42"
  },
  {
    "id": 55,
    "title": "With Metaforce, I found the resources to make a radical change.",
    "description": "With Metaforce, I found the resources to make a radical change.",
    "creator_id": 1,
    "person_name": "Shedrack Chukwuemeka",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/OUTQ5B3Upw0",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_26.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_26.png",
    "created_at": "2023-11-16 12:27:44",
    "updated_at": "2023-11-16 12:27:44"
  },
  {
    "id": 56,
    "title": "My life has become more meaningful and rich thanks to Metaforce.",
    "description": "My life has become more meaningful and rich thanks to Metaforce.",
    "creator_id": 1,
    "person_name": "Kholismulya",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/udCGuIThLKE",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_27.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_27.png",
    "created_at": "2023-11-16 12:27:47",
    "updated_at": "2023-11-16 12:27:47"
  },
  {
    "id": 57,
    "title": "Metaforce opened up new horizons of possibilities for me.",
    "description": "Metaforce opened up new horizons of possibilities for me.",
    "creator_id": 1,
    "person_name": "Mmadu Akpan",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/shMi3uEriKk",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_28.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_28.png",
    "created_at": "2023-11-16 12:27:49",
    "updated_at": "2023-11-16 12:27:49"
  },
  {
    "id": 58,
    "title": "My dreams have become more real thanks to the influence of Metaforce.",
    "description": "My dreams have become more real thanks to the influence of Metaforce.",
    "creator_id": 1,
    "person_name": "Olga Sergiivna",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/tashZvobPtc",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_29.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_29.png",
    "created_at": "2023-11-16 12:27:52",
    "updated_at": "2023-11-16 12:27:52"
  },
  {
    "id": 59,
    "title": "With Metaforce, I realized how important it is to strive for a better life.",
    "description": "With Metaforce, I realized how important it is to strive for a better life.",
    "creator_id": 1,
    "person_name": "Dewi Jusiana",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/9G7iLmYev6M",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_30.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_30.png",
    "created_at": "2023-11-16 12:27:56",
    "updated_at": "2023-11-16 12:27:56"
  },
  {
    "id": 60,
    "title": "My life changed beyond recognition after meeting Metaforce.",
    "description": "My life changed beyond recognition after meeting Metaforce.",
    "creator_id": 1,
    "person_name": "Kenzy",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/_R2fnJcbO7M",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_31.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_31.png",
    "created_at": "2023-11-16 12:37:08",
    "updated_at": "2023-11-16 12:37:08"
  },
  {
    "id": 61,
    "title": "Metaforce was the starting boost I needed.",
    "description": "Metaforce was the starting boost I needed.",
    "creator_id": 1,
    "person_name": "Denejniy Doctor",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/AFYurgdzFNc",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_32.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_32.png",
    "created_at": "2023-11-16 12:37:22",
    "updated_at": "2023-11-16 12:37:22"
  },
  {
    "id": 62,
    "title": "Thanks to Metaforce, I redefined my values and priorities.",
    "description": "Thanks to Metaforce, I redefined my values and priorities.",
    "creator_id": 1,
    "person_name": "Maryana Shmilenko",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/1TBRVc2TySQ",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_33.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_33.png",
    "created_at": "2023-11-16 12:37:41",
    "updated_at": "2023-11-16 12:37:41"
  },
  {
    "id": 63,
    "title": "With Metaforce, I began to perceive life from a new perspective.",
    "description": "With Metaforce, I began to perceive life from a new perspective.",
    "creator_id": 1,
    "person_name": "Eldjo",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/KmnGkmBxWC8",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_34.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_34.png",
    "created_at": "2023-11-16 12:37:46",
    "updated_at": "2023-11-16 12:37:46"
  },
  {
    "id": 64,
    "title": "Metaforce has been the key to unlocking my potential.",
    "description": "Metaforce has been the key to unlocking my potential.",
    "creator_id": 1,
    "person_name": "Golden",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/yy06W48Qx1w",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_35.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_35.png",
    "created_at": "2023-11-16 12:37:51",
    "updated_at": "2023-11-16 12:37:51"
  },
  {
    "id": 65,
    "title": "My life began a new chapter thanks to the influence of Metaforce.",
    "description": "My life began a new chapter thanks to the influence of Metaforce.",
    "creator_id": 1,
    "person_name": "Malik Zain",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/9b8eQx367HE",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_36.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_36.png",
    "created_at": "2023-11-16 12:37:54",
    "updated_at": "2023-11-16 12:37:54"
  },
  {
    "id": 66,
    "title": "With Metaforce, I realized how change can be beneficial.",
    "description": "With Metaforce, I realized how change can be beneficial.",
    "creator_id": 1,
    "person_name": "Valeria",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/o7Ii1dFXJgU",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_37.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_37.png",
    "created_at": "2023-11-16 12:37:57",
    "updated_at": "2023-11-16 12:37:57"
  },
  {
    "id": 67,
    "title": "Metaforce has given me the belief that I can change my life.",
    "description": "Metaforce has given me the belief that I can change my life.",
    "creator_id": 1,
    "person_name": "Haris",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/skZjXYvX5eE",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_38.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_38.png",
    "created_at": "2023-11-16 12:38:00",
    "updated_at": "2023-11-16 12:38:00"
  },
  {
    "id": 68,
    "title": "My life has changed drastically since meeting Metaforce.",
    "description": "My life has changed drastically since meeting Metaforce.",
    "creator_id": 1,
    "person_name": "Ivan Levan",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/OG2ldloVW1Y",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_39.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_39.png",
    "created_at": "2023-11-16 12:38:02",
    "updated_at": "2023-11-16 12:38:02"
  },
  {
    "id": 69,
    "title": "With Metaforce, I realized that true change starts from within.",
    "description": "With Metaforce, I realized that true change starts from within.",
    "creator_id": 1,
    "person_name": "Liu Chao",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/7YRHFqn19Es",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_40.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_40.png",
    "created_at": "2023-11-16 12:38:03",
    "updated_at": "2023-11-16 12:38:03"
  },
  {
    "id": 70,
    "title": "I hope these variations work for you!",
    "description": "I hope these variations work for you!",
    "creator_id": 1,
    "person_name": "Prina Prahatin",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/Eo1WLA44gfI",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_41.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_41.png",
    "created_at": "2023-11-16 12:38:06",
    "updated_at": "2023-11-16 12:38:06"
  },
  {
    "id": 71,
    "title": "Metaforce has become a source of inspiration for dramatic changes in my life.",
    "description": "Metaforce has become a source of inspiration for dramatic changes in my life.",
    "creator_id": 1,
    "person_name": "Michi",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/iucIU5vQPCw",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_42.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_42.png",
    "created_at": "2023-11-16 12:38:08",
    "updated_at": "2023-11-16 12:38:08"
  },
  {
    "id": 72,
    "title": "My life has been transformed by the power of Metaforce.",
    "description": "My life has been transformed by the power of Metaforce.",
    "creator_id": 1,
    "person_name": "Stanislav",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/Fv1jlR5q4jY",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_43.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_43.png",
    "created_at": "2023-11-16 12:38:09",
    "updated_at": "2023-11-16 12:38:09"
  },
  {
    "id": 73,
    "title": "My routine and views have changed since getting to know Metaforce.",
    "description": "My routine and views have changed since getting to know Metaforce.",
    "creator_id": 1,
    "person_name": "Wang Dan",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/4qYOHKRlXN8",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_44.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_44.png",
    "created_at": "2023-11-16 12:38:11",
    "updated_at": "2023-11-16 12:38:11"
  },
  {
    "id": 74,
    "title": "I am grateful to Metaforce for what it has done for me and my life.",
    "description": "I am grateful to Metaforce for what it has done for me and my life.",
    "creator_id": 1,
    "person_name": "Svetlana",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/oQ9i-QV6DXQ",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_45.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_45.png",
    "created_at": "2023-11-16 12:38:13",
    "updated_at": "2023-11-16 12:38:13"
  },
  {
    "id": 75,
    "title": "Metaforce brought to my life the changes that I dreamed about.",
    "description": "Metaforce brought to my life the changes that I dreamed about.",
    "creator_id": 1,
    "person_name": "Agus Kusnadi",
    "rating": 5,
    "video_link": "https://www.youtube.com/embed/pttv6RYxuEQ",
    "priority": 0,
    "image_desktop": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_46.png",
    "image_mobile": "https://metaforce-hub.fra1.cdn.digitaloceanspaces.com/video-testimonial/reviews_46.png",
    "created_at": "2023-11-16 12:38:16",
    "updated_at": "2023-11-16 12:38:16"
  }
]';
        $items = json_decode($jsonData, true);

        $removeKeys = function ($item) {
            unset($item['id']);
            unset($item['created_at']);
            unset($item['updated_at']);

            return $item;
        };

        $items = array_map($removeKeys, $items);

        $items = array_values($items);

        foreach ($items as $item) {
            $videoTestimonial = new VideoTestimonial;

            $videoTestimonial->title = $item['title'];
            $videoTestimonial->description = $item['description'];
            $videoTestimonial->person_name = $item['person_name'];
            $videoTestimonial->creator_id = 100;
            $videoTestimonial->video_link = $item['video_link'];
            $videoTestimonial->image_desktop = $item['image_desktop'];
            $videoTestimonial->image_mobile = $item['image_mobile'];

            $videoTestimonial->save();
        }
    }
}
