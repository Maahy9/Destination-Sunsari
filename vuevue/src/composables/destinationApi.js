import { Ref } from "vue";
import axios from "axios";

export default function useDestination() {
    const url = "http://127.0.0.1:8000/api/destination/"
    const destinationData = ref([])
    const error = ref(null)

    const getAllDestination = async () => {
        destinationData.value = []
        error.value = null;

        try {
            const res = await axios (url)
            destinationData.value = res.data   
             //console.log resets the data

        } catch (err) {
            error.value = err 
            //console.log error
        }
    }
    return {
        destinationData,
        error,
        getAllDestination
    }
}
