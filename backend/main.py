import streamlit as st
import requests

st.title("Hello API Test with FastAPI")

user_input = st.text_input("Enter a message to POST (create):")

url = "http://10.10.0.118:3306/hello"

if st.button("Send (POST)"):
    if not user_input:
        st.warning("Please enter a message first!")
    else:
        try:
            response = requests.post(url, json={"message": user_input})
            if response.status_code == 200:
                data = response.json()
                st.success(f"POST response: {data.get('reply')}")
            else:
                st.error(f"POST Error: {response.status_code}")
        except Exception as e:
            st.error(f"POST request failed: {e}")

if st.button("Read (GET)"):
    try:
        response = requests.get(url)
        if response.status_code == 200:
            data = response.json()
            st.success(f"GET response: {data.get('reply')}")
        else:
            st.error(f"GET Error: {response.status_code}")
    except Exception as e:
        st.error(f"GET request failed: {e}")
